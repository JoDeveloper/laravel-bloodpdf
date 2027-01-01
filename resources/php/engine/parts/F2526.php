<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2526 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
do {
do {
$t0 = ($l2 === 0);
if ($t0) { break 1; }
$t1 = (($l1 & 255) === 2);
if ($t1) { break 2; }
} while (false);
$l2 = $l1 & 255;
$t2 = __loadI32((($l2 << (2 & 31)) & 0xFFFFFFFF) + 1239104);
$t3 = __loadI64((($l2 << (3 & 31)) & 0xFFFFFFFF) + 1239080);
F98::run($l0, $t2, $t3);
return;
} while (false);
F904::run($l0, 1245576, $l2);
F99::run($l0, 93);
}
}
