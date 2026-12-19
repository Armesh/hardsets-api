<?php namespace App\Transformers;

use League\Fractal;
use League\Fractal\TransformerAbstract;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;

class UserTransformer extends TransformerAbstract
{
	/**
	 * List of resources possible to include
	 *
	 * @var  array
	 */
	protected $availableIncludes = ['programs', 'prs', 'bodystat', 'roles'];

	/**
	 * List of resources to automatically include
	 *
	 * @var  array
	 */
	protected $defaultIncludes = [];

	/**
	 * Transform object into a generic array
	 *
	 * @var  object
	 */
	public function transform( \App\Models\User $resource)
	{
		return $resource -> toArray();
	}

	public function includePrograms( $resource ){
		if( $resource -> programs ) return $this->collection($resource -> programs, new ProgramTransformer);
	}

	public function includePrs( $resource ){
		if( $resource -> prs ) return $this->collection($resource -> days, new PrTransformer);
	}

	public function includeRoles( $resource ){
		if( $resource -> roles ) return $this->collection($resource -> roles,  function($resource) {
			return $resource -> toArray();
		});
	}


	public function includeBodystat( $resource ){
		if( $resource -> bodystat ) return $this->item($resource -> bodystat, new BodystatTransformer);
	}
}

?>
