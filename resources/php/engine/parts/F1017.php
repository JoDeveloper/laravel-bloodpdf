<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1017 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
$l3 = 0;
$t0 = __loadI64($l0 + 16);
$l2 = $t0;
$t1 = __loadI64($l0 + 8);
$l3 = (int)(($l2 < -6917529027641081856));
$l2 = ($l3) ? ((__shru64($l2, 56)) & 31) : $t1;
$l2 = (__ltu64($l1, $l2)) ? $l2 : $l1;
$t2 = __loadI32($l0);
$l0 = ((($l3) ? $l0 : $t2) + (($l1 & 0xFFFFFFFF))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t3 = ($l2 === $l1);
if ($t3) { break 1; }
$t4 = __loadI328U($l0);
$l3 = $t4;
$t5 = ((int)(($l3 < 33))) & (((__shru64(4294981120, $l3)) & 0xFFFFFFFF));
if ($t5) { break 2; }
$t6 = ($l3 === 44);
if ($t6) { break 2; }
$l2 = $l1;
} while (false);
$s0 = $l2;
return $s0;
} while (false);
$l0 = ($l0 + 1) & 0xFFFFFFFF;
$l1 = __add64($l1, 1);
continue 1;
}
return $s0;
}
}
