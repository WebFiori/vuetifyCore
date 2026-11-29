<?php

namespace Themes\VuetifyCore\Cli;

use WebFiori\Framework\Ui\WebPage;
use WebFiori\Framework\Writers\ClassWriter;
use WebFiori\Ui\HTMLNode;

/**
 * A class which is used to write system bar section class of the theme.
 *
 * @author Ibrahim
 */
class SysBarWriter extends ClassWriter {
    /**
     * 
     * @var string
     */
    private $wf;
    private $version;
    public function __construct(VuetifyThemeClassWriter $writer) {
        parent::__construct('SystemBarSection', $writer->getPath(), $writer->getNamespace());

        $this->addUseStatement(WebPage::class);
        $this->addUseStatement(HTMLNode::class);
        $this->wf = $writer->getWireframe();
        $this->version = $writer->getVersion();
    }
    public function getWireframe() : string {
        return $this->wf;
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
        $wireframe = $this->getWireframe();

        if ($this->version == 2) {
            $this->append('parent::__construct(\'v-system-bar\', [', 2);
            $this->append("'app'", 3);
            $this->append(']);', 2);
        } else {
            // Layout is automatic since Vuetify 3. The 'app' prop was removed.
            $this->append('parent::__construct(\'v-system-bar\');', 2);
        }
        $this->append("\$this->addChild('v-spacer');", 2);
        $this->append("\$this->addChild('v-icon')->text('mdi-square');", 2);
        $this->append("\$this->addChild('v-icon')->text('mdi-circle');", 2);
        $this->append("\$this->addChild('v-icon')->text('mdi-triangle');", 2);
        $this->append('}', 1);
        $this->append('}');
    }

    public function writeClassComment() {
        $this->append('/**');
        $this->append('  * This class represents system bar section of the theme.');
        $this->append('  */');
    }

    public function writeClassDeclaration() {
        $this->append("class ".$this->getName().' extends HTMLNode {');
    }

}
