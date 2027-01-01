<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F373 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0.0;
$l3 = 0.0;
$l4 = 0.0;
$l5 = 0.0;
$l6 = 0.0;
$l7 = 0.0;
$l8 = 0.0;
$l9 = 0.0;
$l10 = 0.0;
$l11 = 0.0;
if (($addr = $l1 + 504) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t1 = F619::run($t0);
$l2 = $t1;
if (($addr = $l1 + 488) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t3 = F619::run($t2);
$l3 = $t3;
if (($addr = $l1 + 480) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t5 = F619::run($t4);
$l4 = $t5;
if (($addr = $l1 + 496) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t7 = F619::run($t6);
$l5 = $t7;
if (($addr = $l1 + 416) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t9 = __loadI328U((($l1 + 428) & 0xFFFFFFFF));
$t10 = F620::run($t8, $t9);
$l6 = $t10;
if (($addr = $l1 + 384) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t12 = __loadI328U((($l1 + 396) & 0xFFFFFFFF));
$t13 = F620::run($t11, $t12);
$l7 = $t13;
if (($addr = $l1 + 368) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t15 = __loadI328U((($l1 + 380) & 0xFFFFFFFF));
$t16 = F620::run($t14, $t15);
if (($addr = $l1 + 400) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t18 = __loadI328U((($l1 + 412) & 0xFFFFFFFF));
$t19 = F620::run($t17, $t18);
if (($addr = $l1 + 520) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 536) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l8 = (($t16 + $t19) + $t20) + $t21;
$l9 = 36.0;
if (($addr = $l1 + 472) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l10 = ((\floor(((($t22 * (1.3333333333333333)) * (64.0)) + (0.5)))) * (0.015625)) * (0.75);
$l11 = 36.0;
do {
if (($addr = $l1 + 464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 528) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l2 = (((((\floor(((($t23 * (1.3333333333333333)) * (64.0)) + (0.5)))) * (0.015625)) * (0.75)) - $l2) - $l3) - ((($l6 + $l7) + $t24) + $t25);
$t26 = ($l2 < (36.0));
if ($t26) { break 1; }
$l11 = 36.0;
$t27 = ($l2 != $l2);
if ($t27) { break 1; }
$l11 = $l2;
$t28 = ($l2 != (36.0));
if ($t28) { break 1; }
$l11 = 36.0;
} while (false);
do {
$l2 = (($l10 - $l4) - $l5) - $l8;
$t29 = ($l2 < (36.0));
if ($t29) { break 1; }
$t30 = ($l2 != $l2);
if ($t30) { break 1; }
$l9 = $l2;
$t31 = ($l2 != (36.0));
if ($t31) { break 1; }
$l9 = 36.0;
} while (false);
__storeF64($l0 + 8, $l9);
__storeF64($l0, $l11);
}
}
