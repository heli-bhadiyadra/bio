<?php

namespace NITSAN\NsThemeT3Bio\Domain\Model;

/**
 * News
 */
class News extends \GeorgRinger\News\Domain\Model\News {

	/**
	 * @var string
	 */
	protected $color;

	/**
	 * @return string
	 */
	public function getcolor() {
		return $color = $this->color;
	}

	/**
	 * @param string $color
	 */
	public function setcolor($color) {
		$this->color = $color;
	}
}
