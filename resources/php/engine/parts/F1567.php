<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1567 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0;
$l4 = 0;
$l5 = 0;
do {
do {
do {
$t0 = __loadI64($l0 + 152);
$t1 = !__ltu64($l1, $t0);
if ($t1) { break 1; }
$l3 = 0;
$t2 = __loadI64($l0 + 224);
$t3 = __loadI32($l0 + 144);
$l1 = ($t3 + (__mul32($l1, 28))) & 0xFFFFFFFF;
$t4 = __loadI3216U($l1 + 24);
$l4 = $t4;
$t5 = !__ltu64($l4, $t2);
if ($t5) { break 3; }
$t6 = __loadI32($l0 + 216);
$l0 = ($t6 + (__mul32($l4, 24))) & 0xFFFFFFFF;
do {
$t7 = __loadI328U($l1 + 27);
$t8 = $t7 & 1;
if ($t8) { break 1; }
$t9 = __loadI64($l0 + 16);
$l5 = $t9;
$t10 = __loadI64($l0 + 8);
$l1 = (int)(($l5 < -6917529027641081856));
$t11 = __loadI64($l2 + 16);
$t12 = ($l1) ? ((__shru64($l5, 56)) & 31) : $t10;
$l5 = $t11;
$t13 = __loadI64($l2 + 8);
$l4 = (int)(($l5 < -6917529027641081856));
$l5 = ($l4) ? ((__shru64($l5, 56)) & 31) : $t13;
$t14 = ($t12 !== $l5);
if ($t14) { break 4; }
$t15 = (((int)(($l5 === 0))) === 0);
if ($t15) { break 3; }
$s0 = 1;
return $s0;
} while (false);
$t16 = F302::run($l0, $l2);
$s0 = $t16;
return $s0;
} while (false);
F48::run(1130116292, 4);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t17 = __loadI32($l0);
$t18 = __loadI32($l2);
$t19 = F21::run(($l1) ? $l0 : $t17, ($l4) ? $l2 : $t18, ($l5 & 0xFFFFFFFF));
$l3 = (int)(($t19 === 0));
} while (false);
return $l3;
}
}
