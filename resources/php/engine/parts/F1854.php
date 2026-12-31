<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1854 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$t0 = __loadI64($l0 + 16);
$l3 = $t0;
$t1 = __loadI64($l0 + 8);
$l4 = (int)(($l3 < -6917529027641081856));
$l5 = ($l4) ? ((__shru64($l3, 56)) & 31) : $t1;
$l3 = (__ltu64($l1, $l5)) ? $l5 : $l1;
$t2 = __loadI32($l0);
$l0 = ((($l4) ? $l0 : $t2) + (($l1 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l2 = $l2 & 255;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t3 = ($l3 === $l1);
if ($t3) { break 1; }
$t4 = __loadI328U($l0);
$t5 = ($t4 !== $l2);
if ($t5) { break 2; }
$l5 = $l1;
} while (false);
$s0 = $l5;
return $s0;
} while (false);
$l0 = ($l0 + 1) & 0xFFFFFFFF;
$l1 = __add64($l1, 1);
continue 1;
}
return $s0;
}
}
