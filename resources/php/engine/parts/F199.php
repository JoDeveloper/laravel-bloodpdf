<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F199 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0.0;
$l6 = 0.0;
$l7 = 0.0;
$l8 = 0.0;
$l9 = 0.0;
$l10 = 0;
$l11 = 0.0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l4 = ($__bloodpdfEngineG0 - 720) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
F182::run(($l4 + 664) & 0xFFFFFFFF, $l1, 1245144);
F182::run(($l4 + 552) & 0xFFFFFFFF, ($l4 + 664) & 0xFFFFFFFF, 1245288);
$t0 = F195::run(($l4 + 552) & 0xFFFFFFFF, 0.0);
$l5 = $t0;
do {
if (($addr = $l4 + 552) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1 = \ord($__bloodpdfEngineM[$addr]);
$t2 = ($t1 < 2);
if ($t2) { break 1; }
F178::run(($l4 + 552) & 0xFFFFFFFF);
} while (false);
F182::run(($l4 + 496) & 0xFFFFFFFF, ($l4 + 664) & 0xFFFFFFFF, 1246176);
$t3 = F195::run(($l4 + 496) & 0xFFFFFFFF, 0.0);
$l6 = $t3;
do {
if (($addr = $l4 + 496) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t4 = \ord($__bloodpdfEngineM[$addr]);
$t5 = ($t4 < 2);
if ($t5) { break 1; }
F178::run(($l4 + 496) & 0xFFFFFFFF);
} while (false);
$t6 = F229::run($l1);
$l7 = $t6;
F182::run(($l4 + 440) & 0xFFFFFFFF, ($l4 + 664) & 0xFFFFFFFF, 1246560);
$t7 = F195::run(($l4 + 440) & 0xFFFFFFFF, 0.0);
$l8 = $t7;
do {
if (($addr = $l4 + 440) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t8 = \ord($__bloodpdfEngineM[$addr]);
$t9 = ($t8 < 2);
if ($t9) { break 1; }
F178::run(($l4 + 440) & 0xFFFFFFFF);
} while (false);
F182::run(($l4 + 384) & 0xFFFFFFFF, ($l4 + 664) & 0xFFFFFFFF, 1245024);
do {
if (($addr = $l4 + 664) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t10 = \ord($__bloodpdfEngineM[$addr]);
$t11 = ($t10 < 2);
if ($t11) { break 1; }
F178::run(($l4 + 664) & 0xFFFFFFFF);
} while (false);
$t12 = F195::run(($l4 + 384) & 0xFFFFFFFF, 0.0);
$l9 = $t12;
do {
if (($addr = $l4 + 384) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t13 = \ord($__bloodpdfEngineM[$addr]);
$t14 = ($t13 < 2);
if ($t14) { break 1; }
F178::run(($l4 + 384) & 0xFFFFFFFF);
} while (false);
$l7 = $l7 + $l8;
F182::run(($l4 + 608) & 0xFFFFFFFF, $l1, 1245624);
do {
do {
do {
do {
do {
do {
do {
do {
if (($addr = $l4 + 608) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t15 = \ord($__bloodpdfEngineM[$addr]);
$l1 = $t15;
$t16 = ($l1 !== 5);
if ($t16) { break 1; }
F182::run(($l4 + 328) & 0xFFFFFFFF, ($l4 + 608) & 0xFFFFFFFF, 1246248);
if (($addr = $l4 + 336) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t17 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l4 + 328) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t18 = \ord($__bloodpdfEngineM[$addr]);
$l1 = $t18;
$l10 = (($l1 === 1)) ? $t17 : 2;
$l10 = ((int)((($l10 & 255) === 2))) | $l10;
do {
$t19 = ($l1 < 2);
if ($t19) { break 1; }
F178::run(($l4 + 328) & 0xFFFFFFFF);
} while (false);
$t20 = (($l10 & 1) === 0);
if ($t20) { break 2; }
F182::run(($l4 + 272) & 0xFFFFFFFF, ($l4 + 608) & 0xFFFFFFFF, 1245480);
F182::run(($l4 + 216) & 0xFFFFFFFF, ($l4 + 272) & 0xFFFFFFFF, 1245840);
do {
if (($addr = $l4 + 272) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t21 = \ord($__bloodpdfEngineM[$addr]);
$t22 = ($t21 < 2);
if ($t22) { break 1; }
F178::run(($l4 + 272) & 0xFFFFFFFF);
} while (false);
$t23 = F195::run(($l4 + 216) & 0xFFFFFFFF, 12.0);
$l8 = $t23;
do {
if (($addr = $l4 + 216) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t24 = \ord($__bloodpdfEngineM[$addr]);
$t25 = ($t24 < 2);
if ($t25) { break 1; }
F178::run(($l4 + 216) & 0xFFFFFFFF);
} while (false);
F182::run(($l4 + 160) & 0xFFFFFFFF, ($l4 + 608) & 0xFFFFFFFF, 1246680);
$t26 = F195::run(($l4 + 160) & 0xFFFFFFFF, 10.0);
$l11 = $t26;
do {
if (($addr = $l4 + 160) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t27 = \ord($__bloodpdfEngineM[$addr]);
$t28 = ($t27 < 2);
if ($t28) { break 1; }
F178::run(($l4 + 160) & 0xFFFFFFFF);
} while (false);
$t29 = F196::run($l8, $l11);
$l8 = $t29;
F182::run(($l4 + 104) & 0xFFFFFFFF, ($l4 + 608) & 0xFFFFFFFF, 1245024);
$l8 = $l8 + (12.0);
if (($addr = $l4 + 104) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t30 = \ord($__bloodpdfEngineM[$addr]);
$l1 = $t30;
$t31 = ($l1 < 2);
if ($t31) { break 3; }
F178::run(($l4 + 104) & 0xFFFFFFFF);
break 4;
} while (false);
$t32 = ($l1 < 2);
if ($t32) { break 7; }
F178::run(($l4 + 608) & 0xFFFFFFFF);
break 7;
} while (false);
F178::run(($l4 + 608) & 0xFFFFFFFF);
break 6;
} while (false);
$t33 = ($l1 === 0);
if ($t33) { break 2; }
} while (false);
F178::run(($l4 + 608) & 0xFFFFFFFF);
break 2;
} while (false);
F182::run(($l4 + 48) & 0xFFFFFFFF, ($l4 + 608) & 0xFFFFFFFF, 1246560);
F178::run(($l4 + 608) & 0xFFFFFFFF);
$l1 = 0;
F189::run($l4, ($l4 + 48) & 0xFFFFFFFF, 1097352, 0, 0, 0);
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t34;
__storeI64($l4 + 40, $l12);
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t35;
__storeI64($l4 + 32, $l13);
if (($addr = $l4 + 4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l4 + 28, $t36);
if (($addr = $l4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t37;
__storeI32($l4 + 24, $l10);
do {
if (($addr = $l4 + 48) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t38 = \ord($__bloodpdfEngineM[$addr]);
$t39 = ($t38 < 2);
if ($t39) { break 1; }
F178::run(($l4 + 48) & 0xFFFFFFFF);
} while (false);
do {
$l14 = (int)(($l12 < -6917529027641081856));
$t40 = ((($l14) ? (((($l12 >> 56) & 255)) & 31) : $l13) !== 6);
if ($t40) { break 1; }
$t41 = F21::run(($l14) ? (($l4 + 24) & 0xFFFFFFFF) : $l10, 1055137, 6);
$l1 = (int)(($t41 === 0));
} while (false);
do {
$t42 = ($l12 < 1);
if ($t42) { break 1; }
F64::run(($l4 + 24) & 0xFFFFFFFF);
} while (false);
$t43 = ($l1 === 0);
if ($t43) { break 2; }
} while (false);
$l9 = $l9 + $l8;
break 2;
} while (false);
$l7 = $l7 + $l8;
} while (false);
$t44 = F196::run(1.0, ($l2 - $l5) - $l6);
$l2 = $t44;
$t45 = F196::run(1.0, ($l3 - $l7) - $l9);
__storeF64($l0 + 24, $t45);
__storeF64($l0 + 16, $l2);
__storeF64($l0 + 8, $l7);
__storeF64($l0, $l5);
$__bloodpdfEngineG0 = ($l4 + 720) & 0xFFFFFFFF;
}
}
