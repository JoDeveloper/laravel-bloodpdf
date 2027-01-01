<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1177 {
public static function run($l0) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$t0 = __loadI64($l0 + 16);
$l1 = $t0;
$t1 = __loadI64($l0 + 8);
$l2 = (int)(($l1 < -6917529027641081856));
$l3 = ($l2) ? ((__shru64($l1, 56)) & 31) : $t1;
$t2 = __loadI32($l0);
$l0 = ($l2) ? $l0 : $t2;
$l1 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
$t3 = ($l3 !== $l1);
if ($t3) { break 1; }
$l1 = $l3;
break 2;
} while (false);
$t4 = __loadI328U($l0);
$l2 = ($t4 + 4294967287) & 0xFFFFFFFF;
$t5 = ($l2 > 23);
if ($t5) { break 1; }
$t6 = ((1 << ($l2 & 31)) & 0xFFFFFFFF) & 8388635;
if ($t6) { break 2; }
} while (false);
$s0 = (int)(!__ltu64($l1, $l3));
return $s0;
} while (false);
$l0 = ($l0 + 1) & 0xFFFFFFFF;
$l1 = __add64($l1, 1);
continue 1;
}
return $s0;
}
}
