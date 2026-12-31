<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F761 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0.0;
$l8 = 0;
$l9 = 0.0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0.0;
$l13 = 0.0;
do {
do {
do {
$t0 = __loadI328U($l1);
$t1 = ($t0 === 0);
if ($t1) { break 1; }
$l4 = ($l1 + 8) & 0xFFFFFFFF;
$l5 = 0;
$l6 = 0;
$t2 = __loadI328U((($l1 + 216) & 0xFFFFFFFF));
$t3 = $t2;
if ($t3 === 0) { break 3; } elseif ($t3 === 1) { break 2; } elseif ($t3 === 2) { break 2; } elseif ($t3 === 3) { break 2; } elseif ($t3 === 4) { break 3; } else { break 2; }
} while (false);
__storeI64($l0 + 88, 0);
__storeI64($l0 + 80, 4618441417868443648);
__storeI64($l0 + 96, 0);
__storeI64($l0 + 104, 0);
__storeI64($l0 + 120, 0);
__storeI64($l0 + 112, 4616189618054758400);
__storeI64($l0 + 128, 0);
__storeI64($l0 + 136, 0);
__storeI64($l0 + 16, 0);
__storeI328($l0 + 14, 1);
__storeI3216($l0 + 12, 258);
__storeI32($l0 + 8, 4287137928);
__storeI64($l0, 4602678819172646912);
__storeI64($l0 + 23, 0);
__storeI64($l0 + 32, 0);
__storeI64($l0 + 39, 0);
__storeI64($l0 + 55, 0);
__storeI64($l0 + 48, 0);
__storeI64($l0 + 64, 0);
__storeI32($l0 + 144, 0);
__storeI64($l0 + 72, 0);
return;
} while (false);
$l6 = 1;
$t4 = F934::run(($l1 + 200) & 0xFFFFFFFF, $l3);
$l7 = $t4;
$t5 = ($l7 < (0.0));
if ($t5) { break 1; }
$l8 = \unpack('q', \pack('e', $l7))[1];
$t6 = __ltu64(9218868437227405312, ($l8 & 9223372036854775807));
if ($t6) { break 1; }
$l5 = (($l7 > (0.0))) ? $l8 : 0;
} while (false);
$t7 = F934::run($l4, $l3);
$l7 = $t7;
$t8 = F934::run(($l1 + 32) & 0xFFFFFFFF, $l2);
$l9 = $t8;
$t9 = F934::run(($l1 + 56) & 0xFFFFFFFF, $l3);
$l3 = $t9;
$t10 = F934::run(($l1 + 80) & 0xFFFFFFFF, $l2);
$l10 = $t10;
$t11 = F934::run(($l1 + 104) & 0xFFFFFFFF, $l2);
$l11 = $t11;
$t12 = F934::run(($l1 + 128) & 0xFFFFFFFF, $l2);
$l12 = $t12;
$t13 = F934::run(($l1 + 152) & 0xFFFFFFFF, $l2);
$l13 = $t13;
$t14 = F934::run(($l1 + 176) & 0xFFFFFFFF, $l2);
$l2 = $t14;
__storeF64($l0 + 96, (($l3 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l3))[1]) & 9223372036854775807))) ? (0.0) : $l3) : (0.0));
__storeF64($l0 + 88, (($l9 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l9))[1]) & 9223372036854775807))) ? (0.0) : $l9) : (0.0));
__storeF64($l0 + 80, (($l7 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l7))[1]) & 9223372036854775807))) ? (0.0) : $l7) : (0.0));
__storeF64($l0 + 104, (($l10 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l10))[1]) & 9223372036854775807))) ? (0.0) : $l10) : (0.0));
$t15 = __loadI64($l1 + 248);
__storeI64($l0, $t15);
$t16 = __loadI64($l1 + 256);
__storeI64($l0 + 8, $t16);
$t17 = __loadI64($l1 + 264);
__storeI64($l0 + 16, $t17);
$t18 = __loadI64($l1 + 272);
__storeI64($l0 + 24, $t18);
$t19 = __loadI64($l1 + 280);
__storeI64($l0 + 32, $t19);
$t20 = __loadI64($l1 + 288);
__storeI64($l0 + 40, $t20);
__storeF64($l0 + 112, (($l11 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l11))[1]) & 9223372036854775807))) ? (0.0) : $l11) : (0.0));
__storeF64($l0 + 120, (($l12 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l12))[1]) & 9223372036854775807))) ? (0.0) : $l12) : (0.0));
__storeF64($l0 + 128, (($l13 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l13))[1]) & 9223372036854775807))) ? (0.0) : $l13) : (0.0));
__storeF64($l0 + 136, (($l2 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l2))[1]) & 9223372036854775807))) ? (0.0) : $l2) : (0.0));
$t21 = __loadI32($l1 + 312);
__storeI32($l0 + 144, $t21);
__storeI64($l0 + 64, $l6);
__storeI64($l0 + 72, $l5);
$t22 = __loadI64($l1 + 304);
__storeI64($l0 + 56, $t22);
$t23 = __loadI64($l1 + 296);
__storeI64($l0 + 48, $t23);
}
}
