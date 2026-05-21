<?php

function uploadFile($file, $path)
{
    if ($file && $file->isValid()) {
        $name = $file->getRandomName();
        $file->move($path, $name);
        return $name;
    }
    return null;
}