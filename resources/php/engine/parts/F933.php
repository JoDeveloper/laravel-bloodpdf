<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F933 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l5 = 0.0;
$l6 = 0.0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l5 = 0.0;
$l6 = 0.0;
do {
$t0 = __loadI328U($l1 + 2852);
$t1 = ($t0 !== 1);
if ($t1) { break 1; }
$l7 = ($l1 + 1248) & 0xFFFFFFFF;
$t2 = __loadI328U((($l1 + 1264) & 0xFFFFFFFF));
$l8 = $t2;
do {
do {
do {
do {
$t3 = __loadI328U((($l1 + 1312) & 0xFFFFFFFF));
$t4 = ($t3 === 0);
if ($t4) { break 1; }
$l9 = ($l1 + 1296) & 0xFFFFFFFF;
$t5 = (($l8 & 255) === 0);
if ($t5) { break 2; }
$t6 = (($l4 & 1) === 0);
if ($t6) { break 2; }
$t7 = F934::run($l7, $l2);
$l5 = -$t7;
break 4;
} while (false);
$t8 = $l8 & 255;
if ($t8) { break 2; }
$l5 = 0.0;
break 3;
} while (false);
$t9 = F934::run($l9, $l2);
$l5 = $t9;
break 2;
} while (false);
$t10 = F934::run($l7, $l2);
$l5 = -$t10;
} while (false);
$l4 = 0;
do {
do {
$t11 = __loadI328U((($l1 + 1240) & 0xFFFFFFFF));
$l8 = $t11;
$t12 = ($l8 === 0);
if ($t12) { break 1; }
$t13 = (((int)(($l3 < (0.0)))) === 0);
if ($t13) { break 2; }
$t14 = ($l8 === 2);
if ($t14) { break 1; }
$t15 = __loadF64((($l1 + 1232) & 0xFFFFFFFF));
$l4 = ((int)(($l8 !== 3))) | ((int)(($t15 == (0.0))));
} while (false);
do {
$t16 = __loadI328U((($l1 + 1288) & 0xFFFFFFFF));
$l8 = $t16;
$t17 = ($l8 === 0);
if ($t17) { break 1; }
do {
do {
$t18 = (((int)(($l3 < (0.0)))) === 0);
if ($t18) { break 1; }
$t19 = $l4;
if ($t19) { break 4; }
$l6 = 0.0;
$t20 = ($l8 === 2);
if ($t20) { break 5; }
$t21 = ($l8 !== 3);
if ($t21) { break 2; }
$t22 = __loadF64((($l1 + 1280) & 0xFFFFFFFF));
$t23 = ($t22 == (0.0));
if ($t23) { break 2; }
break 5;
} while (false);
$t24 = $l4;
if ($t24) { break 3; }
} while (false);
$t25 = F934::run(($l1 + 1272) & 0xFFFFFFFF, (($l3 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l3))[1]) & 9223372036854775807))) ? (0.0) : $l3) : (0.0));
$l6 = -$t25;
break 3;
} while (false);
$l6 = 0.0;
$t26 = ($l4 === 0);
if ($t26) { break 2; }
} while (false);
$t27 = F934::run(($l1 + 1224) & 0xFFFFFFFF, (($l3 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l3))[1]) & 9223372036854775807))) ? (0.0) : $l3) : (0.0));
$l6 = $t27;
} while (false);
__storeF64($l0, $l5);
__storeF64($l0 + 8, $l6);
}
}
