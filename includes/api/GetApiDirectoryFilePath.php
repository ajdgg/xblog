<?php
namespace XBlog\Api;

class GetApiDirectoryFilePath {
    public static function getApiDirectoryFilePath() {
        global $serverRouter;
        $it = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($serverRouter . '/api', \FilesystemIterator::SKIP_DOTS)
        );

        $da = [];
        foreach($it as $k=>$d){
            $file_path = str_replace($serverRouter, '', $d->getPathname());
            $file_path = str_replace('\\', '/', $file_path);

            $new_str = preg_replace('/\[([^]]+)\]/', '([^\/]*)', str_replace('.php', '', $file_path));
            preg_match_all('/\[([^]]+)\]/', str_replace('.php', '', $file_path), $paramNames);
            $da[] = [
                    "name" => $d->getBasename('.' . $d->getExtension()),
                    'url' => $file_path,
                    'router' => $new_str,
                    'l' => $paramNames[1],
                    'path' => $d->getRealPath(),
            ];
        }

        return $da;
    }
}