<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F213 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0.0;
$l8 = 0.0;
$l9 = 0.0;
$l3 = ($__bloodpdfEngineG0 - 160) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
F59::run(($l3 + 32) & 0xFFFFFFFF, $l1);
$t0 = __loadI64($l3 + 48);
$l4 = $t0;
__storeI64($l3 + 96, $l4);
$t1 = __loadI64($l3 + 40);
__storeI64($l3 + 88, $t1);
$t2 = __loadI64($l3 + 32);
__storeI64($l3 + 80, $t2);
F60::run(($l3 + 8) & 0xFFFFFFFF, ($l3 + 80) & 0xFFFFFFFF);
$t3 = __loadI64($l3 + 24);
$l5 = $t3;
__storeI64($l3 + 152, $l5);
$t4 = __loadI64($l3 + 16);
__storeI64($l3 + 144, $t4);
$t5 = __loadI64($l3 + 8);
__storeI64($l3 + 136, $t5);
do {
$t6 = ($l4 < 1);
if ($t6) { break 1; }
F61::run(($l3 + 80) & 0xFFFFFFFF);
} while (false);
__storeI64($l3 + 72, 0);
__storeI64($l3 + 64, 69);
__storeI32($l3 + 60, 0);
__storeI32($l3 + 56, 285129);
$t7 = F58::run(($l3 + 56) & 0xFFFFFFFF, ($l3 + 136) & 0xFFFFFFFF);
$l6 = $t7;
do {
$t8 = ($l5 < 1);
if ($t8) { break 1; }
F61::run(($l3 + 136) & 0xFFFFFFFF);
} while (false);
$l4 = 4619285842798575616;
$l5 = 1;
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t9 = $l6;
if ($t9 === 0) { break 11; } elseif ($t9 === 1) { break 1; } elseif ($t9 === 2) { break 2; } elseif ($t9 === 3) { break 3; } elseif ($t9 === 4) { break 4; } elseif ($t9 === 5) { break 5; } elseif ($t9 === 6) { break 6; } elseif ($t9 === 7) { break 7; } elseif ($t9 === 8) { break 8; } else { break 9; }
} while (false);
$l4 = 4620130267728707584;
break 9;
} while (false);
$l4 = 4621678380100616192;
break 8;
} while (false);
$l4 = 4622945017495814144;
break 7;
} while (false);
$l4 = 4623789442425946112;
break 6;
} while (false);
$l4 = 4625759767262920704;
break 5;
} while (false);
$l4 = 4627448617123184640;
break 4;
} while (false);
$t10 = __loadF64($l2 + 32);
$l4 = \unpack('q', \pack('e', ($t10 * (1.2))))[1];
break 3;
} while (false);
$t11 = __loadF64($l2 + 32);
$l4 = \unpack('q', \pack('e', (__fdiv($t11, (1.2)))))[1];
break 2;
} while (false);
$t12 = __loadF64($l2 + 32);
$l7 = $t12;
$t13 = __loadF64($l2 + 8);
$t14 = __loadF64($l2 + 16);
$t15 = __loadF64($l2 + 24);
$t16 = __loadF64($l2 + 40);
$t17 = __loadF64($l2 + 48);
$t18 = __loadF64($l2 + 56);
$t19 = __loadF64($l2 + 64);
$t20 = __loadF64($l2 + 72);
F214::run(($l3 + 104) & 0xFFFFFFFF, $l1, $l7, $t13, $t14, $t15, $t16, $t17, $t18, $t19, $t20);
$l5 = 0;
$l4 = 0;
$t21 = __loadI328U($l3 + 104);
$t22 = ($t21 !== 1);
if ($t22) { break 2; }
$t23 = __loadF64($l3 + 120);
$l8 = $t23;
$t24 = __loadF64($l3 + 112);
$l9 = $t24;
$l5 = 0;
$l4 = 0;
do {
do {
do {
$t25 = __loadI328U($l3 + 128);
$t26 = ($t25 + 4294967295) & 0xFFFFFFFF;
if ($t26 === 0) { break 1; } elseif ($t26 === 1) { break 2; } elseif ($t26 === 2) { break 3; } else { break 5; }
} while (false);
$l4 = (($l9 < (0.0))) ? 0 : (\unpack('q', \pack('e', $l9))[1]);
break 3;
} while (false);
$l4 = \unpack('q', \pack('e', (__fdiv(($l7 * $l8), (100.0)))))[1];
break 2;
} while (false);
$l7 = $l9 + (__fdiv(($l7 * $l8), (100.0)));
$l4 = (($l7 < (0.0))) ? 0 : (\unpack('q', \pack('e', $l7))[1]);
} while (false);
$l5 = 1;
} while (false);
__storeI64($l0, $l5);
__storeI64($l0 + 8, $l4);
$__bloodpdfEngineG0 = ($l3 + 160) & 0xFFFFFFFF;
}
}
