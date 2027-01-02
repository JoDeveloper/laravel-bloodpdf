<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1783 {
public static function run($l0, $l1) {
if ((($l1 <= 65535))) { goto B0; }
F1701::run($l0, (((($l1 + 67043328) & 0xFFFFFFFF) >> (10 & 31)) + 4294957056) & 0xFFFFFFFF);
$l1 = ($l1 & 1023) | 4294958080;
B0:
F1701::run($l0, $l1);
}
}
