<?php namespace App\Transformers;

use League\Fractal;
use League\Fractal\TransformerAbstract;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;

class ExerciseTransformer extends TransformerAbstract
{
	/**
	 * List of resources possible to include
	 *
	 * @var  array
	 */
	protected $availableIncludes = [];

	/**
	 * List of resources to automatically include
	 *
	 * @var  array
	 */
	protected $defaultIncludes = ['muscles'];

	/**
	 * Transform object into a generic array
	 *
	 * @var  object
	 */
	public function transform( \App\Models\Exercise $resource)
	{
		$data = $resource -> toArray();

		return $data;

	}
	public function includeMuscles( $resource ){
		if( $resource -> muscles ) return $this->collection($resource -> muscles, new MuscleTransformer);
	}


}

?>
