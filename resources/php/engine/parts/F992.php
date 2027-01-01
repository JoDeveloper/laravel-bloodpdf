<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F992 {
public static function run($l0) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
do {
do {
$t0 = __loadI64($l0 + 16);
$l1 = $t0;
$t1 = __loadI64($l0 + 8);
$l2 = (int)(($l1 < -6917529027641081856));
$l1 = ($l2) ? ((__shru64($l1, 56)) & 31) : $t1;
$t2 = ($l1 !== 0);
if ($t2) { break 1; }
$l3 = 4294967295;
break 2;
} while (false);
$l3 = 4294967295;
$t3 = __loadI32($l0);
$l4 = ($l2) ? $l0 : $t3;
$t4 = __loadI648U($l4);
$t5 = __loadI648U((($l4 + (((__shru64($l1, 1)) & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t6 = __loadI648U((((($l4 + (($l1 & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4294967295) & 0xFFFFFFFF));
$l5 = __add64((__add64((__add64((__mul64($l1, 67)), $t4)), (__mul64($t5, 31)))), (__mul64($t6, 7)));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l5 = $l5 & 511;
$l0 = ($l5 & 0xFFFFFFFF);
$l2 = ($l0 << (1 & 31)) & 0xFFFFFFFF;
$t7 = __loadI3216U((($l2 + 1241920) & 0xFFFFFFFF));
$l6 = $t7;
$t8 = ($l6 === 0);
if ($t8) { break 2; }
do {
do {
$t9 = __loadI648U((($l0 + 1242944) & 0xFFFFFFFF));
$t10 = ($l1 !== $t9);
if ($t10) { break 1; }
$t11 = __loadI3216U((($l2 + 1240896) & 0xFFFFFFFF));
$l0 = $t11;
$t12 = !__ltu64((__add64($l1, $l0)), 2699);
if ($t12) { break 2; }
$t13 = F807::run(($l0 + 1081586) & 0xFFFFFFFF, $l1, $l4, $l1);
$t14 = (($t13 & 1) === 0);
if ($t14) { break 1; }
$s0 = ($l6 + 4294967295) & 0xFFFFFFFF;
return $s0;
} while (false);
$l5 = __add64($l5, 1);
continue 2;
} while (false);
break;
}
F48::run(1389916400, 41);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
return $l3;
}
}
