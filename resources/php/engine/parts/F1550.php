<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1550 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$t0 = __loadI64($l0 + 8);
$l2 = $t0;
$l3 = (int)(__ltu64(4095, $l2));
$t1 = __loadI64($l1 + 16);
$l4 = $t1;
$t2 = __loadI64($l1 + 8);
$l5 = (($l4 < -6917529027641081856)) ? ((__shru64($l4, 56)) & 31) : $t2;
$l6 = $l3 & ((int)(($l5 !== 0)));
do {
$t3 = $l3;
if ($t3) { break 1; }
$t4 = ($l5 === 0);
if ($t4) { break 1; }
$t5 = __loadI32($l1);
$l3 = (($l4 < -6917529027641081856)) ? $l1 : $t5;
$l4 = $l5;
do {
$l7 = __sub64(4096, $l2);
$t6 = !__ltu64($l7, $l5);
if ($t6) { break 1; }
$l4 = __add64($l2, -4096);
$l1 = ((($l3 - (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4096) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t7 = (((int)(($l4 === 0))) === 0);
if ($t7) { break 1; }
$s0 = 1;
return $s0;
} while (false);
do {
$t8 = __loadI328S($l1);
$t9 = (__s32($t8) > __s32(4294967231));
if ($t9) { break 1; }
$l1 = ($l1 + 4294967295) & 0xFFFFFFFF;
$l4 = __add64($l4, 1);
continue 2;
} while (false);
break;
}
$l4 = __sub64(0, $l4);
} while (false);
$l6 = (int)(__ltu64($l7, $l5));
F98::run($l0, $l3, $l4);
} while (false);
return $l6;
}
}
