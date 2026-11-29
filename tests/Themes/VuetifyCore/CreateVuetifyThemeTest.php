<?php
namespace webfiori\framework\test\cli;

use Themes\VuetifyCore\Cli\CreateVuetifyThemeCommand;
use WebFiori\Cli\CommandTestCase;

class CreateVuetifyThemeTest extends CommandTestCase {
    const WIREFRAMES = ['Base', 'Extended Toolbar', 'System Bar', 'Inbox', 'Side Navigation'];
    /**
     * Version choice index => [label, major version].
     */
    const VERSIONS = [0 => ['Vuetify 4', 4], 1 => ['Vuetify 3', 3], 2 => ['Vuetify 2', 2]];
    /**
     * Syntax that exists only in Vuetify 2 and must not be generated for 3 or 4.
     */
    const LEGACY_SYNTAX = [
        "'app'",
        'mini-variant',
        'shrink-on-scroll',
        'v-list-item-icon',
        'v-list-item-content',
        'v-list-item-title',
        'grey lighten',
        'grey darken',
        '`grey '
    ];
    /**
     * @test
     */
    public function testPrompts() {
        $ns = 'TestTheme\\Prompts';
        $name = 'PromptsTheme';
        $path = ROOT_PATH . DS . str_replace('\\', DS, $ns);
        $this->cleanupTestResources($path);

        $output = $this->executeSingleCommand(new CreateVuetifyThemeCommand(), [], [
            '0',
            '0',
            $name,
            $ns
        ]);
        $this->assertEquals([
            "Select theme wireframe:\n",
            "0: Base <--\n",
            "1: Extended Toolbar\n",
            "2: System Bar\n",
            "3: Inbox\n",
            "4: Side Navigation\n",
            "Select Vuetify version:\n",
            "0: Vuetify 4 <--\n",
            "1: Vuetify 3\n",
            "2: Vuetify 2\n",
            "Enter a name for the new class:\n",
            "Enter namespace for the class: Enter = 'Themes\Vuetify'\n",
            "Creating new vuetify theme based on 'Base' wireframe (Vuetify 4)...\n",
            "Your theme was successfully created.\n"
        ], $output);
        $this->cleanupTestResources($path);
    }
    /**
     * The version prompt must default to Vuetify 4.
     * 
     * @test
     */
    public function testDefaultVersionIsFour() {
        $ns = 'TestTheme\\DefaultVersion';
        $path = ROOT_PATH . DS . str_replace('\\', DS, $ns);
        $this->cleanupTestResources($path);

        $this->executeSingleCommand(new CreateVuetifyThemeCommand(), [], [
            '0',
            '',
            'DefaultVersionTheme',
            $ns
        ]);
        $this->assertStringContainsString('extends VueHeadSectionV4 {', file_get_contents($path . DS . 'HeadSection.php'));
        $this->cleanupTestResources($path);
    }
    public static function combinations() : array {
        $retVal = [];

        foreach (self::WIREFRAMES as $wfIndex => $wireframe) {
            foreach (self::VERSIONS as $vIndex => $v) {
                $retVal["$wireframe / ".$v[0]] = [$wfIndex, $wireframe, $vIndex, $v[1]];
            }
        }

        return $retVal;
    }
    /**
     * @test
     * @dataProvider combinations
     */
    public function testGenerate(int $wfIndex, string $wireframe, int $vIndex, int $major) {
        $suffix = str_replace(' ', '', $wireframe).'V'.$major;
        $ns = 'TestTheme\\'.$suffix;
        $name = $suffix.'Theme';
        $path = ROOT_PATH . DS . str_replace('\\', DS, $ns);
        $this->cleanupTestResources($path);

        $this->executeSingleCommand(new CreateVuetifyThemeCommand(), [], [
            (string) $wfIndex,
            (string) $vIndex,
            $name,
            $ns
        ]);

        $expectedFiles = [$name . '.php', 'AsideSection.php', 'FooterSection.php', 'HeaderSection.php', 'HeadSection.php'];

        if ($wireframe == 'System Bar' || $wireframe == 'Inbox') {
            $expectedFiles[] = 'SystemBarSection.php';
        }
        $all = '';

        foreach ($expectedFiles as $fileName) {
            $filePath = $path . DS . $fileName;
            $this->assertTrue(file_exists($filePath), "File not found: " . $filePath);

            // The theme class itself legitimately references the 'app' element ID.
            if ($fileName != $name . '.php') {
                $all .= file_get_contents($filePath);
            }
            require_once $filePath;
            $this->assertTrue(class_exists($ns.'\\'.explode('.', $fileName)[0]), "Class not found: " . $fileName);
        }
        $head = file_get_contents($path . DS . 'HeadSection.php');
        $this->assertStringContainsString("extends VueHeadSectionV$major {", $head);
        $this->assertStringContainsString('parent::__construct($page);', $head);
        $this->assertStringNotContainsString(';;', $all);

        if ($major == 2) {
            $this->assertStringContainsString("'app'", file_get_contents($path . DS . 'AsideSection.php'));
        } else {
            foreach (self::LEGACY_SYNTAX as $legacy) {
                $this->assertStringNotContainsString($legacy, $all, "Vuetify 2 syntax '$legacy' found in Vuetify $major theme.");
            }
        }
        $aside = file_get_contents($path . DS . 'AsideSection.php');
        $header = file_get_contents($path . DS . 'HeaderSection.php');

        if ($wireframe == 'Side Navigation') {
            $this->assertStringContainsString($major == 2 ? 'mini-variant' : "'rail'", $aside);
        }
        if ($wireframe == 'Inbox') {
            $this->assertStringContainsString($major == 2 ? 'v-list-item-content' : ':prepend-icon', $aside);
        }
        if ($wireframe == 'Extended Toolbar') {
            $this->assertStringContainsString($major == 2 ? 'shrink-on-scroll' : 'scroll-behavior', $header);
        }
        $this->cleanupTestResources($path);
    }
    /**
     * Deletes all resources created by a test in the specified path
     * 
     * @param string $path The path to clean up
     */
    public function cleanupTestResources($path) {
        if (is_dir($path)) {
            $files = glob($path . DS . '*');
            foreach ($files as $file) {
                if (is_file($file)) {
                    unlink($file);
                }
            }
            rmdir($path);
        }
        
        // Also remove parent directory if empty
        $parentPath = dirname($path);
        if (is_dir($parentPath) && count(glob($parentPath . DS . '*')) === 0) {
            rmdir($parentPath);
        }
    }
}
