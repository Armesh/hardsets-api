<?php namespace App\Transformers;

use League\Fractal;
use League\Fractal\TransformerAbstract;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;

class DayExerciseTransformer extends TransformerAbstract
{
	/**
	 * List of resources possible to include
	 *
	 * @var  array
	 */
	protected $availableIncludes = ['day','exercise'];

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
	public function transform( \App\Models\DayExercise $resource)
	{
		$data = $resource -> toArray();
		$data['seq'] = floatval($data['seq']);
		$data['intensity'] = floatval($data['intensity']);
		return $data;
	}

	public function includeDay( $resource ){
		if( $resource -> day ) return $this->item($resource -> day, new DayTransformer);
	}

	public function includeExercise( $resource ){
		if( $resource -> exercise ) return $this->item($resource -> exercise, new ExerciseTransformer);
	}

}

?>
