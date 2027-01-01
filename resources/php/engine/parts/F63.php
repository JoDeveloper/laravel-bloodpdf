<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F63 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l2 = 4294967295;
do {
$t0 = __loadI64($l1 + 16);
$l3 = $t0;
$t1 = __loadI64($l1 + 8);
$l4 = (($l3 < -6917529027641081856)) ? ((__shru64($l3, 56)) & 31) : $t1;
$t2 = ($l4 === 0);
if ($t2) { break 1; }
$t3 = __loadI64($l0 + 16);
$l5 = $t3;
$t4 = __loadI64($l0 + 8);
$l6 = (($l5 < -6917529027641081856)) ? ((__shru64($l5, 56)) & 31) : $t4;
$t5 = __ltu64($l6, (__add64($l4, 2)));
if ($t5) { break 1; }
$t6 = __loadI32($l0);
$l7 = (($l5 < -6917529027641081856)) ? $l0 : $t6;
$l8 = 0;
$t7 = __loadI32($l1);
$l9 = (($l3 < -6917529027641081856)) ? $l1 : $t7;
if ($l4 > 0 && $l4 <= $l6 - 2 && $l6 <= 65536
    && $l6 <= $__bloodpdfEngineN - $l7 && $l4 <= $__bloodpdfEngineN - $l9) {
    __deadline();
    $needle = __mem_read($l9, $l4);
    if (\str_contains($needle, ';')) return 0xFFFFFFFF;
    $table = __mem_read($l7, $l6);
    $table[0] = ';';
    $pos = \strpos($table, ';'.$needle.';');
    return $pos === false ? 0xFFFFFFFF : \substr_count($table, ';', 0, $pos);
}
$t8 = __loadI328U($l9);
$l10 = $t8 & 255;
$l3 = 1;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l5 = __add64($l3, $l4);
$t9 = __ltu64($l5, $l3);
if ($t9) { break 2; }
$t10 = !__ltu64($l5, $l6);
if ($t10) { break 3; }
do {
$l0 = ($l3 & 0xFFFFFFFF);
$l1 = ($l7 + $l0) & 0xFFFFFFFF;
$t11 = __loadI328U($l1);
$t12 = ($t11 !== $l10);
if ($t12) { break 1; }
$t13 = __loadI328U((($l7 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t14 = ($t13 !== 59);
if ($t14) { break 1; }
$l0 = ($l7 + $l0) & 0xFFFFFFFF;
$l5 = $l4;
$l11 = $l9;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t15 = (((int)(($l5 === 0))) === 0);
if ($t15) { break 1; }
$l2 = $l8;
break 6;
} while (false);
$t16 = __loadI328U($l0);
$t17 = __loadI328U($l11);
$l12 = $t17;
$t18 = ($t16 !== $l12);
if ($t18) { break 2; }
$l5 = __add64($l5, -1);
$l0 = ($l0 + 1) & 0xFFFFFFFF;
$l11 = ($l11 + 1) & 0xFFFFFFFF;
$t19 = ($l12 !== 59);
if ($t19) { continue 1; }
break;
}
} while (false);
$l5 = (__ltu64($l3, $l6)) ? $l6 : $l3;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t20 = ($l5 === $l3);
if ($t20) { break 1; }
$t21 = __loadI328U($l1);
$t22 = ($t21 !== 59);
if ($t22) { break 2; }
$l5 = $l3;
} while (false);
$l1 = ($l8 + 1) & 0xFFFFFFFF;
$t23 = (__s32($l1) < __s32($l8));
if ($t23) { break 3; }
$l3 = __add64($l5, 1);
$l8 = $l1;
continue 4;
} while (false);
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$l3 = __add64($l3, 1);
continue 1;
}
} while (false);
break;
}
F45::run(1879344044, 112);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1879344044, 36);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
return $l2;
}
}
