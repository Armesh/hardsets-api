<?php namespace App\Transformers;

use League\Fractal;
use League\Fractal\TransformerAbstract;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;

class PrTransformer extends TransformerAbstract
{
	/**
	 * List of resources possible to include
	 *
	 * @var  array
	 */
	protected $availableIncludes = ['user', 'exercise'];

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
	public function transform( \App\Models\Pr $resource)
	{
		$data = $resource -> toArray();
		$data['date'] = $resource->date->format('Y-m-d');
		return $data;
	}

	public function includeUser( $resource ){
		if( $resource -> user ) return $this->item($resource -> user, new UserTransformer);
	}

	public function includeExercise( $resource ){
		if( $resource -> exercise ) return $this->item($resource -> exercise, new ExerciseTransformer);
	}
}

?>
