<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1304 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l4 = ($l0 + 1256) & 0xFFFFFFFF;
$l5 = ($l0 + 1232) & 0xFFFFFFFF;
$l6 = (($l1 & 65535) << (32 & 63)) | $l2;
$t0 = __loadI32($l0 + 1256);
$l7 = $t0;
$t1 = __loadI64($l0 + 1264);
$l8 = $t1;
$t2 = __loadI32($l0 + 1232);
$l9 = $t2;
$t3 = __loadI64($l0 + 1240);
$l10 = $t3;
$l11 = 0;
$l12 = 0;
$l13 = $l3 & 65535;
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t4 = ($l10 === $l11);
if ($t4) { break 2; }
do {
do {
$t5 = __loadI64($l9);
$t6 = ($t5 !== $l6);
if ($t6) { break 1; }
$t7 = !__ltu64($l11, $l8);
if ($t7) { break 5; }
$t8 = __loadI3216U($l7);
$t9 = ($t8 === $l13);
if ($t9) { break 2; }
} while (false);
$l11 = __add64($l11, 1);
$l9 = ($l9 + 8) & 0xFFFFFFFF;
$l7 = ($l7 + 2) & 0xFFFFFFFF;
$l12 = ($l12 + 1) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$t10 = __loadI64($l0 + 1288);
$t11 = !__ltu64($l11, $t10);
if ($t11) { break 3; }
$t12 = __loadI32($l0 + 1280);
$t13 = __loadI3216U((($t12 + (($l12 << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$s0 = $t13;
return $s0;
} while (false);
$t14 = F1306::run($l0, $l1, $l3, $l2);
$l9 = $t14;
$t15 = F74::run($l5, 8, 4155938735);
__storeI64($t15, $l6);
$t16 = F74::run($l4, 2, 4155938735);
__storeI3216($t16, $l3);
$t17 = F74::run(($l0 + 1280) & 0xFFFFFFFF, 2, 4155938735);
__storeI3216($t17, $l9);
$s0 = $l9;
return $s0;
} while (false);
F48::run(2077969367, 23);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(2077969367, 29);
throw new \RuntimeException('wasm trap: unreachable');
}
}
