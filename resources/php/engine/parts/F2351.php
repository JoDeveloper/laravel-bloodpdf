<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2351 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l3 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
do {
do {
$t0 = __loadI64($l0 + 16);
$l4 = $t0;
$t1 = __loadI64($l0 + 8);
$l5 = (int)(($l4 < -6917529027641081856));
$l6 = ($l5) ? ((__shru64($l4, 56)) & 31) : $t1;
$t2 = !__ltu64($l2, $l6);
if ($t2) { break 1; }
$t3 = __loadI32($l0);
$t4 = __loadI328U((((($l5) ? $l0 : $t3) + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t5 = ($t4 <= 225);
if ($t5) { break 1; }
F120::run(($l3 + 48) & 0xFFFFFFFF, $l0, $l2);
$t6 = __loadI32($l3 + 48);
$l5 = $t6;
$t7 = __loadI64($l3 + 56);
$l4 = $t7;
do {
$t8 = ((($l1 + 4294839834) & 0xFFFFFFFF) > 25);
if ($t8) { break 1; }
$t9 = ((($l5 + 4294839834) & 0xFFFFFFFF) < 26);
if ($t9) { break 3; }
} while (false);
do {
do {
$t10 = ($l1 === 35);
if ($t10) { break 1; }
$t11 = ($l1 === 42);
if ($t11) { break 1; }
$t12 = ((($l1 + 4294967248) & 0xFFFFFFFF) < 10);
if ($t12) { break 1; }
do {
$t13 = ((($l1 + 4294837504) & 0xFFFFFFFF) > 4294964479);
if ($t13) { break 1; }
$t14 = ((($l1 + 4294954240) & 0xFFFFFFFF) >= 4294962432);
if ($t14) { break 1; }
$t15 = ($l1 === 174);
if ($t15) { break 1; }
$t16 = ($l1 !== 169);
if ($t16) { break 4; }
} while (false);
$l7 = $l2;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l4 = $l7;
$t17 = !__ltu64($l4, $l6);
if ($t17) { break 5; }
$l7 = __sub64($l4, $l2);
$t18 = __ltu64($l4, $l7);
if ($t18) { break 3; }
$t19 = __ltu64(59, $l7);
if ($t19) { break 5; }
F120::run(($l3 + 16) & 0xFFFFFFFF, $l0, $l4);
$t20 = __loadI64($l3 + 24);
$l7 = $t20;
$t21 = __loadI32($l3 + 16);
$l1 = $t21;
$t22 = ((($l1 + 4294839301) & 0xFFFFFFFF) < 5);
if ($t22) { continue 1; }
$t23 = ($l1 === 65039);
if ($t23) { continue 1; }
$t24 = ($l1 !== 8205);
if ($t24) { break 5; }
$t25 = !__ltu64($l7, $l6);
if ($t25) { break 5; }
F120::run($l3, $l0, $l7);
$t26 = __loadI64($l3 + 8);
$l7 = $t26;
$t27 = __loadI32($l3);
$l1 = $t27;
$t28 = ((($l1 + 4294837504) & 0xFFFFFFFF) > 4294964479);
if ($t28) { continue 1; }
$t29 = ((($l1 + 4294956032) & 0xFFFFFFFF) < 4294964992);
if ($t29) { break 5; }
continue 1;
}
} while (false);
$l4 = (($l5 === 65039)) ? $l4 : $l2;
$t30 = !__ltu64($l4, $l6);
if ($t30) { break 2; }
F120::run(($l3 + 32) & 0xFFFFFFFF, $l0, $l4);
$l4 = $l2;
$t31 = __loadI32($l3 + 32);
$t32 = ($t31 !== 8419);
if ($t32) { break 3; }
$t33 = __loadI64($l3 + 40);
$l4 = $t33;
break 3;
} while (false);
F45::run(534451064, 111);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l4 = $l2;
} while (false);
$__bloodpdfEngineG0 = ($l3 + 64) & 0xFFFFFFFF;
return $l4;
}
}
