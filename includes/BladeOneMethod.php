<?php
namespace XBlog;

class BladeOneMethod extends \eftec\bladeone\BladeOne {
    public function compileData($expression) {
        global $xdata;
        $args = $this->getArgs($expression);
        foreach ($args as $key => $value) {
            $xdata[] = $key;
            return "<?php global \${{$key}};?>";
        }
    }

    public function runtimeVite($args) {
        global $vitef;
        $vitef[] = ['path' => $args[0], 'type' => $args[1]];
    }

    public function runtimeTitle($args) {
        global $page_title;
        $args[0] ? $page_title = $args[0] : null;
    }

    public function runtimeEnv($args) {
        global $xenv;
        foreach ($args as $arg) {
            $xenv[] = $arg;
        }
    }
}