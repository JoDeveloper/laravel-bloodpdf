<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1725 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0.0;
$l3 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
F1343::run(($l3 + 8) & 0xFFFFFFFF, $l0, $l1);
do {
do {
$t0 = __loadI3216S($l3 + 30);
$l1 = $t0;
$t1 = (($l1 >= 0x80000000 ? $l1 - 0x100000000 : $l1) >= __s32(1));
if ($t1) { break 1; }
$l4 = 0.5;
break 2;
} while (false);
$l4 = __fdiv(((float)($l1 & 65535)), (1000.0));
} while (false);
$__bloodpdfEngineG0 = ($l3 + 48) & 0xFFFFFFFF;
return $l2 * $l4;
}
}
