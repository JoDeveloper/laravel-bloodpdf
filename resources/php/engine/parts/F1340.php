<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1340 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l3 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$t0 = __loadI64($l2 + 16);
$l4 = $t0;
$t1 = __loadI64($l2 + 8);
$l5 = (int)(($l4 < -6917529027641081856));
$l6 = ($l5) ? ((__shru64($l4, 56)) & 31) : $t1;
do {
do {
do {
$t2 = ($l1 > 13);
if ($t2) { break 1; }
$t3 = __loadI32($l2);
$l7 = ($l5) ? $l2 : $t3;
$l4 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t4 = !__ltu64($l4, $l6);
if ($t4) { break 3; }
do {
$t5 = __loadI328U((($l7 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t6 = ($t5 > 126);
if ($t6) { break 1; }
$l4 = __add64($l4, 1);
continue 2;
} while (false);
F120::run($l3, $l2, $l4);
$l8 = 0;
$t7 = __loadI32($l3);
$l5 = $t7;
$t8 = __loadI64($l3 + 8);
$l4 = $t8;
$t9 = F2350::run($l2, $l5, $l4);
$t10 = $t9 & 1;
if ($t10) { break 4; }
$t11 = ($l5 < 32);
if ($t11) { continue 1; }
$t12 = F82::run($l5);
$t13 = $t12 & 1;
if ($t13) { continue 1; }
$t14 = F1269::run($l0, $l1, $l5);
$t15 = $t14 & 1;
if ($t15) { continue 1; }
break 4;
}
} while (false);
do {
$t16 = __loadI64($l0 + 32);
$l5 = ($l1 + 4294967282) & 0xFFFFFFFF;
$t17 = !__ltu64($l5, $t16);
if ($t17) { break 1; }
$t18 = __loadI32($l2);
$l7 = (($l4 < -6917529027641081856)) ? $l2 : $t18;
$l4 = 0;
$t19 = __loadI32($l0 + 24);
$l1 = ($t19 + (__mul32($l5, 1624))) & 0xFFFFFFFF;
$l0 = ($l1 + 384) & 0xFFFFFFFF;
$l9 = ($l1 + 376) & 0xFFFFFFFF;
$t20 = __loadI328U((($l1 + 783) & 0xFFFFFFFF));
$l10 = $t20 & 1;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t21 = !__ltu64($l4, $l6);
if ($t21) { break 4; }
do {
do {
do {
do {
$t22 = __loadI328S((($l7 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l5 = $t22;
$t23 = (__s32($l5) < __s32(0));
if ($t23) { break 1; }
$t24 = ($l5 <= 31);
if ($t24) { break 3; }
$t25 = ($l5 === 127);
if ($t25) { break 2; }
$t26 = $l10;
if ($t26) { break 3; }
$t27 = __loadI64($l0);
$t28 = !__ltu64(($l5 & 255), $t27);
if ($t28) { break 4; }
$t29 = __loadI32($l9);
$t30 = __loadI3216U((($t29 + ((($l5 & 255) << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$t31 = ($t30 === 0);
if ($t31) { break 7; }
break 3;
} while (false);
F120::run(($l3 + 16) & 0xFFFFFFFF, $l2, $l4);
$l8 = 0;
$t32 = __loadI32($l3 + 16);
$l5 = $t32;
$t33 = __loadI64($l3 + 24);
$l4 = $t33;
$t34 = F2350::run($l2, $l5, $l4);
$t35 = $t34 & 1;
if ($t35) { break 8; }
$t36 = F82::run($l5);
$t37 = $t36 & 1;
if ($t37) { continue 4; }
$t38 = F79::run($l1, $l5);
$t39 = (($t38 & 65535) === 0);
if ($t39) { break 8; }
continue 4;
} while (false);
$t40 = __loadI64($l0);
$t41 = __ltu64($t40, 128);
if ($t41) { break 4; }
$t42 = __loadI32($l9);
$t43 = __loadI3216U((($t42 + 254) & 0xFFFFFFFF));
$t44 = ($t43 === 0);
if ($t44) { break 5; }
} while (false);
$l4 = __add64($l4, 1);
continue 2;
} while (false);
break;
}
F48::run(1951087051, 61);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1951087051, 73);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l8 = 0;
break 2;
} while (false);
$l8 = 1;
} while (false);
$__bloodpdfEngineG0 = ($l3 + 32) & 0xFFFFFFFF;
return $l8;
}
}
