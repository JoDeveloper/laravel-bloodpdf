<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2367 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l1 = ($__bloodpdfEngineG0 - 224) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l1;
do {
do {
if (($addr = $l0) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t0 = \ord($__bloodpdfEngineM[$addr]);
$t1 = ($t0 === 5);
if ($t1) { break 1; }
$l2 = 0;
break 2;
} while (false);
F182::run(($l1 + 168) & 0xFFFFFFFF, $l0, 1233600);
$l2 = 1;
do {
do {
do {
if (($addr = $l1 + 168) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t2 = \ord($__bloodpdfEngineM[$addr]);
$l3 = $t2;
$t3 = ($l3 <= 1);
if ($t3) { break 1; }
$l0 = ($l1 + 168) & 0xFFFFFFFF;
break 2;
} while (false);
$t4 = $l3;
if ($t4) { break 2; }
F182::run(($l1 + 112) & 0xFFFFFFFF, $l0, 1234992);
$l2 = 1;
do {
if (($addr = $l1 + 112) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t5 = \ord($__bloodpdfEngineM[$addr]);
$l3 = $t5;
$t6 = ($l3 <= 1);
if ($t6) { break 1; }
$l0 = ($l1 + 112) & 0xFFFFFFFF;
break 2;
} while (false);
$t7 = $l3;
if ($t7) { break 2; }
F182::run(($l1 + 56) & 0xFFFFFFFF, $l0, 1233792);
$l2 = 1;
do {
if (($addr = $l1 + 56) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t8 = \ord($__bloodpdfEngineM[$addr]);
$l3 = $t8;
$t9 = ($l3 <= 1);
if ($t9) { break 1; }
$l0 = ($l1 + 56) & 0xFFFFFFFF;
break 2;
} while (false);
$t10 = $l3;
if ($t10) { break 2; }
F182::run($l1, $l0, 1234872);
if (($addr = $l1) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t11 = \ord($__bloodpdfEngineM[$addr]);
$l0 = $t11;
if (($addr = $l1 + 8) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t12 = \ord($__bloodpdfEngineM[$addr]);
$l2 = ((int)(($l0 === 1))) & $t12;
$t13 = ($l0 < 2);
if ($t13) { break 3; }
$l0 = $l1;
} while (false);
F178::run($l0);
break 2;
} while (false);
$l2 = 1;
} while (false);
$__bloodpdfEngineG0 = ($l1 + 224) & 0xFFFFFFFF;
return $l2;
}
}
