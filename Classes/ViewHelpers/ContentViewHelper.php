<?php
namespace Fixpunkt\FpFractionslider\ViewHelpers;

use TYPO3Fluid\Fluid\Core\Rendering\RenderingContextInterface;
use TYPO3Fluid\Fluid\Core\ViewHelper\AbstractViewHelper;

/**
 * ViewHelper zur Rückgabe eines geparsten tt_content Elementes
 */

class ContentViewHelper extends AbstractViewHelper
{
    protected $escapeOutput = false;

    public function initializeArguments(): void
	{
		$this->registerArgument('uid', 'integer', 'UID des Content Element', true);
	}

	/**
	 * Parse content element
	 *
	 * @param array $arguments
     * @param \Closure $renderChildrenClosure
     * @param RenderingContextInterface $renderingContext
	 * @return   string        Geparstes Content Element
	 */
	public function render(): string
    {
        $uid = $this->arguments['uid'];
        $conf = [
          'tables' => 'tt_content',
          'source' => intval($uid),
          'dontCheckPid' => 1,
        ];
        if (isset($GLOBALS['TSFE'])) {
            return $GLOBALS['TSFE']->cObj->cObjGetSingle('RECORDS', $conf);
        } else {
            $cObj = \TYPO3\CMS\Core\Utility\GeneralUtility::makeInstance(\TYPO3\CMS\Frontend\ContentObject\ContentObjectRenderer::class);
            return $cObj->cObjGetSingle('RECORDS', $conf);
        }
    }
}
