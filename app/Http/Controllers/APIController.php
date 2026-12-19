<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use League\Fractal\Pagination\Cursor;
use \Illuminate\Foundation\Http\FormRequest;
use Input;
use Route;
use App\Observers\RestObserver;
use Response;

class APIController extends Controller
{
    protected $model;
    protected $transformer;
    protected $fractalIncludes = []; //includes to parse from fractal (hydrates nested objects)
    protected $request;
    protected $limit;
    protected $currentCursor;
    protected $previousCursor;
    protected $newCursor;
    /**
     * @param Validator Default validator for requests
     */
    protected $requestValidator;

    /**
     * @param Collection callbacks to make after saving. Expects a collection of Closures that will recieve the current model.
     */
    protected $postSaveCallbacks;

    public function __construct(Request $request)
    {
        //Capture the request so we can modify and use it later in following methods
        $this->request = $request;

        //Set fractal includes if given
        if ($this->getParam('include')) {
            $this -> fractalIncludes = explode(',', $this->getParam('include') );
            $this->request->offsetUnset('include');
        }

        //If a custom transformer is specified in the request, then use it
        if( $this->getParam('transformer')) {
            $transformer = $this->request->input('transformer');
            $this -> setFractalTransformer( new $transformer );
            $this->request->offsetUnset('transformer');
        }

        /*
         Set currentCursor to next from the last response
         Set previousCursor to current from the last response
         */
        $this->currentCursor = $request->input('current_cursor', null);
        $this->previousCursor = $request->input('previous_cursor', null);

        $this->limit = $request->input('limit', 500);
        
        $this -> postSaveCallbacks = collect([]);
    }

    /**
     * Set the model
     */
    protected function setModel( \Illuminate\Database\Eloquent\Model $model )
    {
        $this -> model = $model;
        $model::observe( new RestObserver );
    }

    /**
     * Adds an Observer to the model
     */
    protected function addModelObserver( $observer)
    {
        $model = $this -> model;
        $model::observe( $observer );
    }

    /**
     * Set the transformer for the REST endpoints.
     */
    protected function setFractalTransformer( \League\Fractal\TransformerAbstract $transformer )
    {
        $this -> transformer = $transformer;
    }

    /**
     * Sets the validator that will be used on update and store.
     * @param Validator $validator
     */
    protected function setRequestValidator( FormRequest $validator )
    {
        $this -> requestValidator = $validator ;
    }

    /**
     * Adds a callback on post save
     */
    protected function registerPostSaveCallback( \Closure $closure )
    {
        $this -> postSaveCallbacks -> push( $closure );
    }

    /**
     * Adds a callback on post save
     */
    public function doValidation(\Illuminate\Http\Request $request, FormRequest $validator )
    {
        $outcome = \Validator::make(
            $request->all(),
            $validator->rules(),
            $validator->messages()
        );
        if ($outcome->fails()) {
            $err_msg = implode(' ', $outcome->getMessageBag()->all());
            return abort(400, $err_msg);
        }
    }

    protected function getParam($key)
    {
        $params = $this -> getRequestParams($this->request);
        if( isset($params[$key])){
            return $params[$key];
        } else{ return false; }
    }

    /**
     * Get params from a request. Priority is raw Json -> post field data.
     * @param Request request
     * @return Array of request arguments
     */
    protected function getRequestParams()
    {
        $json = $this->request->json()->all();
        return !empty( $json ) ? $json : Input::all();
    }

    /**
     * Resolve callbacks after saving. Passes in the current object. Will bypass $fillable
     */
    protected function resolvePostSaveCallbacks( $object )
    {
        $this -> postSaveCallbacks -> each( function( $callback ) use (&$object){
            $callback($object);
        });
        return $object -> fresh();
    }

    /**
     * Checks if the current route has the given middleware
     * @param String middleware slug
     * @return Boolean
     */
    protected function hasMiddleware( $middleware ){
        $action = Route::getCurrentRoute() -> getAction();
        if(!isset($action['middleware']))
            return false;
        $middlewares = $action['middleware'];
        return count($middlewares) && in_array( $middleware, array_keys($middlewares) );
    }

    /**
     * Index which is also Search endpoint
     */
    public function index()
    {
        //Get the results
        $results = $this->model->limit($this->limit)->get();

        //Apply the transformer to the results
        $transformed_result = fractal()
        ->collection($results)
        ->withResourceName($this->model->getTable())
        ->parseIncludes($this->fractalIncludes)
        ->transformWith($this->transformer)
        ->toArray();

        return Response::success($transformed_result);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return Response
     */
    public function show(int $id)
    {
        $resource_name = strtolower((new \ReflectionClass($this->model))->getShortName());

        $result = $this->model->findOrFail($id);
        $transformed_result = fractal()
        ->item($result)
        ->withResourceName($resource_name)
        ->parseIncludes($this->fractalIncludes)
        ->transformWith($this->transformer)
        ->toArray();

        // return $transformed_result;
        return Response::success($transformed_result);
    }

    public function update(int $id)
    {
        //dd($this->requestValidator);
        $this->doValidation($this->request, $this->requestValidator);

        $params = $this->getRequestParams($this->request);
        //dd($params);
        $object = $this -> model -> findOrFail( $id );
        $object -> update( $params );//subject to $fillable properties
        $object = $this -> resolvePostSaveCallbacks( $object -> fresh() );

        return Response::success($object);
    }


    public function store()
    {
        $this->doValidation($this->request, $this->requestValidator);
        $params = $this->getRequestParams($this->request);
        //dd($params);
        $object = $this -> model -> create($params);//subject to $fillable properties
        $object = $this -> resolvePostSaveCallbacks( $object -> fresh() );

        $resource_name = strtolower((new \ReflectionClass($this->model))->getShortName());

        return Response::success([$resource_name => $object]);
    }

    public function destroy(int $id)
    {
        $model = $this -> model -> findOrFail($id);
        $result = $model->delete();
        return Response::success($result);
    }

    public function search()
    {
        $querying = $this->model;

        //apply column filtering
        $filters = $this->getParam('colFilters');
        if($filters) {
            foreach ($filters as $filter) {
                switch ($filter['method']) {
                    case "where":
                        $querying = $querying->where($filter['column'], $filter['operator'], $filter['val']);
                    break;
                    case "whereIn":
                        if(isset($filter['isExclude']) && $filter['isExclude']) {
                            $querying = $querying->whereNotIn($filter['column'], $filter['vals']);
                        }
                        else {
                            $querying = $querying->whereIn($filter['column'], $filter['vals']);
                        }
                    break;
                    default:
                        abort(400, 'Invalid Filter method (' . $filter['method'] . ')');
                }
            } // foreach
        } //if($filters) 

        //apply models scopes
        $scopes = $this->getParam('scopes');
        if($scopes) {
            foreach ($scopes as $scope) {
                $method = $scope['name'];
                $querying = $querying->$method($scope['vals']);
            }
        }

        //apply fulltext search
        if(property_exists($this -> model, 'searchable')) {
            //if user specified searchable param to overwrite model's searchable columns
            if($this->getParam('searchable')) {
                $this->model->searchable = $this->getParam('searchable');
            }
            $querying = $querying->search($this->getParam('q'));
        }

        //apply sorting and pigination
        $order = $this->getParam('orderBy');
        if($order) { 
            $querying = $querying->orderBy( $order['column'], $order['order']);
            if ($this->currentCursor) {
                if ($order['order'] == 'asc') 
                    $querying = $querying->where($order['column'], '>', $this->currentCursor);
                else 
                    $querying = $querying->where($order['column'], '<', $this->currentCursor);
            }
            $results = $querying->limit($this->limit)->get();

            if($results->isNotEmpty()) {
                $next = $results->last()->{$order['column']};
                //if the $order['column'] was date/datetime, $next might be a Carbon object
                if(is_object($next)) $next = $next->toDateString();
            } else { 
                $next = null; 
            }
            $this->newCursor = $next;
        }
        else {
            if ($this->currentCursor) $querying = $querying->where('id', '>', $this->currentCursor);

            $results = $querying->limit($this->limit)->get();
            
            if($results->isNotEmpty()) 
                $this->newCursor = $results->last()->id;
            else 
                $this->newCursor = null;
        }

        $cursor = new Cursor($this->currentCursor, $this->previousCursor, $this->newCursor, $results->count());
        
        //Apply the transformer to the results
        $transformed_result = fractal()
        ->collection($results)
        ->withResourceName($this->model->getTable())
        ->parseIncludes($this->fractalIncludes)
        ->transformWith($this->transformer)
        ->withCursor($cursor)
        ->toArray();

        return Response::success($transformed_result);
    }

    // public function view() {
    //     $reflection = new \ReflectionClass($this -> model);
    //     $a = $reflection->getShortName();
    //     $b =  __METHOD__;
    //     $b = substr($b, strrpos($b, ':') + 1);
    //     $path = strtolower($a.'/'. $b);
    //     return View::make($path);
    // }
}
