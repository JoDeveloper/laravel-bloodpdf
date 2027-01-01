<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1229 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
do {
do {
do {
$l4 = __sub64($l2, $l1);
$t0 = __ltu64($l2, $l4);
if ($t0) { break 1; }
$l5 = 0;
$t1 = __loadI64($l3 + 16);
$l2 = $t1;
$t2 = __loadI64($l3 + 8);
$l6 = (int)(($l2 < -6917529027641081856));
$t3 = ($l4 !== (($l6) ? ((__shru64($l2, 56)) & 31) : $t2));
if ($t3) { break 3; }
$t4 = __loadI64($l0 + 16);
$l2 = $t4;
$t5 = __loadI64($l0 + 8);
$l7 = (int)(($l2 < -6917529027641081856));
$l2 = ($l7) ? ((__shru64($l2, 56)) & 31) : $t5;
$l8 = __sub64($l2, $l1);
$l2 = (__ltu64($l2, $l8)) ? 0 : $l8;
$t6 = __loadI32($l3);
$l6 = ($l6) ? $l3 : $t6;
$t7 = __loadI32($l0);
$l0 = ((($l7) ? $l0 : $t7) + (($l1 & 0xFFFFFFFF))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t8 = (((int)(($l4 === 0))) === 0);
if ($t8) { break 1; }
$l5 = 1;
break 5;
} while (false);
$t9 = ($l2 === 0);
if ($t9) { break 3; }
$t10 = __loadI328U($l0);
$l3 = $t10;
$t11 = __loadI328U($l6);
$l7 = $t11;
$l4 = __add64($l4, -1);
$l2 = __add64($l2, -1);
$l0 = ($l0 + 1) & 0xFFFFFFFF;
$l6 = ($l6 + 1) & 0xFFFFFFFF;
$t12 = ($l7 === ((((((($l3 + 4294967231) & 0xFFFFFFFF) & 255) < 26)) ? ($l3 | 32) : $l3) & 255));
if ($t12) { continue 1; }
break 4;
}
} while (false);
F45::run(1638692854, 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1638692854, 17);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
return $l5;
}
}
