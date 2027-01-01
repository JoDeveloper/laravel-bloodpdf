<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F881 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = $l3 & 65535;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t0 = (((int)(($l1 === 0))) === 0);
if ($t0) { break 1; }
$s0 = 0;
return $s0;
} while (false);
do {
do {
$t1 = __loadI32($l0);
$t2 = ($t1 !== $l2);
if ($t2) { break 1; }
$t3 = __loadI3216U((($l0 + 4) & 0xFFFFFFFF));
$t4 = ($t3 === $l3);
if ($t4) { break 2; }
} while (false);
$l1 = __add64($l1, -1);
$l0 = ($l0 + 8) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$t5 = __loadI6416U($l0 + 6);
return ($t5 << (16 & 63)) | 1;
}
}
