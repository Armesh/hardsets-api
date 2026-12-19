<?php namespace App\Transformers;

use League\Fractal;
use League\Fractal\TransformerAbstract;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;
use Redis;

class ProgramTransformer extends TransformerAbstract
{
	/**
	 * List of resources possible to include
	 *
	 * @var  array
	 */
	protected $availableIncludes = ['user','days', 'hardsets'];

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
	public function transform( \App\Models\Program $resource)
	{
		$data = $resource -> toArray();
		$data['rest_bet_set'] = floatval($data['rest_bet_set']);
		$data['rest_bet_exr'] = floatval($data['rest_bet_exr']);
		return $data;
	}

	public function includeUser( $resource ){
		if( $resource -> user ) return $this->item($resource -> user, new UserTransformer);
	}

	public function includeDays( $resource ){
		if( $resource -> days ) return $this->collection($resource -> days, new DayTransformer);
	}

	public function includeHardsets( $program ){
		if(Redis::hgetall('program:' . $program->id)) {
			$data=Redis::hgetall('program:' . $program->id)['hardsets']; //get from Redis
			$data = json_decode($data,true); //decode the string stored in Redis into php array
			return $this->item($data, function($resource) {return $resource; });
		}
	}
}

?>
