<?php

namespace Themes\VuetifyCore\Cli;

use Themes\VuetifyCore\VueHeadSectionV2;
use Themes\VuetifyCore\VueHeadSectionV3;
use Themes\VuetifyCore\VueHeadSectionV4;
use WebFiori\Framework\Ui\WebPage;
use WebFiori\Framework\Writers\ClassWriter;
use WebFiori\Ui\HeadNode;

/**
 * A class which is used to write head section class of the theme.
 *
 * @author Ibrahim
 */
class HeadSectionWriter extends ClassWriter {
    /**
     * 
     * @var string
     */
    private $parentClass;
    public function __construct(VuetifyThemeClassWriter $writer) {
        parent::__construct('HeadSection', $writer->getPath(), $writer->getNamespace());
        $this->addUseStatement(WebPage::class);
        $this->addUseStatement(HeadNode::class);

        $parent = [
            2 => VueHeadSectionV2::class,
            3 => VueHeadSectionV3::class,
            4 => VueHeadSectionV4::class
        ][$writer->getVersion()] ?? VueHeadSectionV4::class;
        $this->parentClass = substr($parent, strrpos($parent, '\\') + 1);
        $this->addUseStatement($parent);
    }
    public function writeClassBody() {

        $this->append([
            "/**",
            " * Creates new instance of the class.",
            " */",
        ], 1);
        $this->f('__construct',[
            'page' => 'WebPage'
        ]);
        $this->append([
            'parent::__construct($page);',
            '//TODO: Add any extra JS or Css files here in addition to meta tags.',
        ], 2);
        $this->append('}', 1);
        $this->append('}');
    }

    public function writeClassComment() {
        $this->append('/**');
        $this->append('  * This class represents head section the theme.');
        $this->append('  */');
    }

    public function writeClassDeclaration() {
        $this->append("class ".$this->getName().' extends '.$this->parentClass.' {');
    }

}
