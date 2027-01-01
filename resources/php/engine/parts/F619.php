<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F619 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l4 = 0;
$l5 = 0;
do {
do {
do {
$t0 = __loadI64($l1 + 264);
$t1 = __loadI32($l0 + 84);
$l4 = $t1;
$t2 = !__ltu64($l4, $t0);
if ($t2) { break 1; }
$l5 = 1;
$t3 = __loadI32($l1 + 256);
$l1 = ($t3 + (__mul32($l4, 3128))) & 0xFFFFFFFF;
$t4 = __loadI328U($l1 + 3085);
$t5 = ($t4 === 1);
if ($t5) { break 2; }
$t6 = __loadI328U($l1 + 600);
$t7 = $t6;
if ($t7) { break 3; }
$t8 = __loadI328U($l1 + 176);
$t9 = $t8;
if ($t9) { break 3; }
$t10 = __loadI328U($l1 + 1016);
$t11 = $t10;
if ($t11) { break 3; }
$t12 = __loadI64((($l1 + 2536) & 0xFFFFFFFF));
$t13 = ($t12 !== 0);
if ($t13) { break 3; }
$t14 = __loadI64((($l1 + 1792) & 0xFFFFFFFF));
$t15 = ($t14 !== 0);
if ($t15) { break 3; }
$t16 = __loadI32($l0 + 92);
$l1 = $t16;
$t17 = ($l1 === 4294967295);
if ($t17) { break 2; }
$t18 = !__ltu64($l1, $l3);
if ($t18) { break 2; }
$t19 = __loadI64((((($l2 + (__mul32($l1, 696))) & 0xFFFFFFFF) + 200) & 0xFFFFFFFF));
$t20 = ($t19 === 0);
if ($t20) { break 2; }
break 3;
} while (false);
F48::run(1988432148, 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l5 = 0;
} while (false);
return $l5;
}
}
