<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F399 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
do {
do {
$t0 = ($l5 > 255);
if ($t0) { break 1; }
$l6 = ($l5 + 1) & 0xFFFFFFFF;
$l7 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t1 = ($l7 === $l1);
if ($t1) { break 2; }
do {
$t2 = __loadI64($l2 + 264);
$l8 = ($l0 + (__mul32((($l7 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
$t3 = __loadI32($l8 + 84);
$l5 = $t3;
$t4 = !__ltu64($l5, $t2);
if ($t4) { break 1; }
$l9 = 1;
$t5 = __loadI32($l2 + 256);
$l5 = ($t5 + (__mul32($l5, 3128))) & 0xFFFFFFFF;
$t6 = __loadF64($l5 + 2792);
$t7 = ($t6 < (0.999));
if ($t7) { break 4; }
$t8 = __loadI328U($l5 + 3044);
$t9 = $t8;
if ($t9) { break 4; }
$t10 = __loadI328U($l5 + 3111);
$t11 = $t10;
if ($t11) { break 4; }
$t12 = __loadI64((($l5 + 1936) & 0xFFFFFFFF));
$t13 = ($t12 !== 0);
if ($t13) { break 4; }
$l9 = 1;
$t14 = F1977::run($l5);
$t15 = $t14 & 1;
if ($t15) { break 4; }
$l9 = 1;
$t16 = __loadI32((($l5 + 1784) & 0xFFFFFFFF));
$t17 = __loadI64((($l5 + 1792) & 0xFFFFFFFF));
$l10 = $t17;
$t18 = F1978::run((($l10 === 0)) ? 1298624 : $t16, $l10);
$t19 = $t18 & 1;
if ($t19) { break 4; }
$l9 = 1;
$t20 = __loadI32((($l5 + 2648) & 0xFFFFFFFF));
$t21 = __loadI64((($l5 + 2656) & 0xFFFFFFFF));
$l10 = $t21;
$t22 = F1978::run((($l10 === 0)) ? 1298624 : $t20, $l10);
$t23 = $t22 & 1;
if ($t23) { break 4; }
do {
$t24 = __loadI32($l8 + 92);
$l5 = $t24;
$t25 = ($l5 === 4294967295);
if ($t25) { break 1; }
$t26 = !__ltu64($l5, $l4);
if ($t26) { break 1; }
$l5 = ($l3 + (__mul32($l5, 696))) & 0xFFFFFFFF;
$t27 = __loadI64((($l5 + 248) & 0xFFFFFFFF));
$l10 = $t27;
$t28 = ($l10 === 0);
if ($t28) { break 1; }
$t29 = __loadI32((($l5 + 240) & 0xFFFFFFFF));
$l5 = $t29;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t30 = ($l10 === 0);
if ($t30) { break 2; }
do {
$t31 = __loadI328U($l5);
$l11 = $t31;
$t32 = ($l11 > 24);
if ($t32) { break 1; }
do {
$t33 = ($l11 === 24);
if ($t33) { break 1; }
$t34 = ((1 << ($l11 & 31)) & 0xFFFFFFFF) & 3883680;
if ($t34) { break 8; }
break 2;
} while (false);
$t35 = __loadI328U((($l5 + 328) & 0xFFFFFFFF));
$t36 = $t35;
if ($t36) { break 7; }
$t37 = __loadI328U((($l5 + 8) & 0xFFFFFFFF));
$t38 = $t37;
if ($t38) { break 7; }
$t39 = __loadI328U((($l5 + 408) & 0xFFFFFFFF));
$t40 = $t39;
if ($t40) { break 7; }
$t41 = __loadI328U((($l5 + 168) & 0xFFFFFFFF));
$t42 = $t41;
if ($t42) { break 7; }
} while (false);
$l10 = __add64($l10, -1);
$l5 = ($l5 + 624) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l7 = __add64($l7, 1);
$t43 = __loadI64((($l8 + 40) & 0xFFFFFFFF));
$l10 = $t43;
$t44 = ($l10 === 0);
if ($t44) { continue 2; }
$l9 = 1;
$t45 = __loadI32($l8 + 32);
$t46 = F399::run($t45, $l10, $l2, $l3, $l4, $l6);
$t47 = $t46 & 1;
if ($t47) { break 4; }
continue 2;
} while (false);
break;
}
F48::run(988035265, 27);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l9 = 0;
} while (false);
return $l9;
}
}
