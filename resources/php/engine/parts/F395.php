<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F395 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0.0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l12 = ($__bloodpdfEngineG0 - 176) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l12;
F396::run(($l12 + 152) & 0xFFFFFFFF, $l9, $l10);
$l13 = 0;
do {
$t0 = __loadI64($l9 + 32);
$l14 = $t0;
$t1 = ($l14 === 0);
if ($t1) { break 1; }
F367::run(($l12 + 88) & 0xFFFFFFFF, $l9, $l10, 0, 1244696);
$t2 = __loadF64($l12 + 88);
$l15 = $t2;
$l13 = 1;
F367::run(($l12 + 72) & 0xFFFFFFFF, $l9, $l10, 1, 1244696);
$t3 = __loadF64($l12 + 72);
$t4 = ((\abs(($t3 - $l15))) > (0.5));
if ($t4) { break 1; }
F367::run(($l12 + 56) & 0xFFFFFFFF, $l9, $l10, 2, 1244696);
$t5 = __loadF64($l12 + 56);
$t6 = ((\abs(($t5 - $l15))) > (0.5));
if ($t6) { break 1; }
$l16 = 680;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t7 = (((int)(($l14 === 0))) === 0);
if ($t7) { break 1; }
$l13 = 0;
break 3;
} while (false);
do {
$t8 = __loadI32($l9 + 24);
$l17 = ($t8 + $l16) & 0xFFFFFFFF;
$t9 = __loadI64($l17);
$l18 = $t9;
$t10 = __loadI64((($l17 + 4294967288) & 0xFFFFFFFF));
$t11 = (((($l18 < -6917529027641081856)) ? ((__shru64($l18, 56)) & 31) : $t10) === 0);
if ($t11) { break 1; }
$l13 = 1;
$l17 = ($l17 + 4294967280) & 0xFFFFFFFF;
F367::run(($l12 + 40) & 0xFFFFFFFF, $l9, $l10, 1, $l17);
$t12 = __loadF64($l12 + 40);
$t13 = ((\abs(($t12 - $l15))) > (0.5));
if ($t13) { break 3; }
F367::run(($l12 + 24) & 0xFFFFFFFF, $l9, $l10, 2, $l17);
$t14 = __loadF64($l12 + 24);
$t15 = ((\abs(($t14 - $l15))) > (0.5));
if ($t15) { break 3; }
} while (false);
$l14 = __add64($l14, -1);
$l16 = ($l16 + 920) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t16 = F250::run($l9, $l10);
$l15 = $t16;
F251::run(($l12 + 8) & 0xFFFFFFFF, $l9, $l10, 0, 1244696);
__storeI328($l12 + 128, 1);
__storeI64($l12 + 104, 0);
__storeI64($l12 + 112, 0);
__storeI64($l12 + 120, 0);
$t17 = __loadF64($l12 + 16);
__storeF64($l12 + 144, $t17);
$t18 = __loadF64($l12 + 8);
__storeF64($l12 + 136, $t18);
$t19 = __loadF64($l10 + 264);
F397::run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, ($l12 + 128) & 0xFFFFFFFF, ($l12 + 152) & 0xFFFFFFFF, 0, $t19, $l13, $l15, $l11, 0, 0, ($l12 + 104) & 0xFFFFFFFF);
$__bloodpdfEngineG0 = ($l12 + 176) & 0xFFFFFFFF;
}
}
