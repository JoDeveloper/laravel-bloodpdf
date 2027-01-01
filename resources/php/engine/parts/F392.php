<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F392 {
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
$t0 = __loadI64($l1 + 16);
$l2 = $t0;
$t1 = __loadI64($l1 + 8);
$l3 = (int)(($l2 < -6917529027641081856));
$l4 = ($l3) ? ((__shru64($l2, 56)) & 31) : $t1;
$l5 = ($l4 & 0xFFFFFFFF);
$t2 = __loadI32($l1);
$l6 = ($l3) ? $l1 : $t2;
$t3 = __loadI64($l0 + 224);
$l7 = $t3;
$l8 = 0;
$l1 = 0;
$l2 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t4 = ($l7 === $l2);
if ($t4) { break 2; }
do {
do {
$t5 = __loadI32($l0 + 216);
$l3 = ($t5 + $l1) & 0xFFFFFFFF;
$t6 = __loadI64((($l3 + 16) & 0xFFFFFFFF));
$l9 = $t6;
$t7 = __loadI64((($l3 + 8) & 0xFFFFFFFF));
$l10 = (int)(($l9 < -6917529027641081856));
$t8 = ((($l10) ? ((__shru64($l9, 56)) & 31) : $t7) !== $l4);
if ($t8) { break 1; }
$t9 = ($l4 === 0);
if ($t9) { break 2; }
$t10 = __loadI32($l3);
$t11 = F21::run(($l10) ? $l3 : $t10, $l6, $l5);
$t12 = ($t11 === 0);
if ($t12) { break 2; }
} while (false);
$l2 = __add64($l2, 1);
$l1 = ($l1 + 24) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$t13 = __loadI64($l0 + 152);
$l4 = $t13;
$l8 = 0;
$l1 = 27;
$l5 = (($l2 & 0xFFFFFFFF)) & 65535;
$l2 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l9 = $l2;
$t14 = ($l4 === $l9);
if ($t14) { break 2; }
$l2 = __add64($l9, 1);
$t15 = __loadI32($l0 + 144);
$l3 = ($t15 + $l1) & 0xFFFFFFFF;
$l10 = ($l1 + 28) & 0xFFFFFFFF;
$l1 = $l10;
$t16 = __loadI328U((($l3 + 4294967295) & 0xFFFFFFFF));
$t17 = ($t16 !== 1);
if ($t17) { continue 1; }
$l1 = $l10;
$t18 = __loadI328U($l3);
$t19 = $t18 & 1;
if ($t19) { continue 1; }
$l1 = $l10;
$t20 = __loadI3216U((($l3 + 4294967293) & 0xFFFFFFFF));
$t21 = (($t20 & 65535) !== $l5);
if ($t21) { continue 1; }
break;
}
$l8 = ($l9 << (32 & 63)) | 1;
} while (false);
return $l8;
}
}
