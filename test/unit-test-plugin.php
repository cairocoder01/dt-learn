<?php

class PluginTest extends TestCase
{
    public function test_plugin_installed() {
        activate_plugin( 'disciple-tools-learn/disciple-tools-learn.php' );

        $this->assertContains(
            'disciple-tools-learn/disciple-tools-learn.php',
            get_option( 'active_plugins' )
        );
    }
}
