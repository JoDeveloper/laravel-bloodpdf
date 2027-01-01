<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1201 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l1 = 0;
$l2 = 0;
$l1 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l1;
$l2 = 1;
do {
$t0 = F493::run($l0);
$t1 = $t0 & 1;
if ($t1) { break 1; }
if (($addr = $l0 + 2696) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t3 = __loadI328U((($l0 + 2708) & 0xFFFFFFFF));
$t4 = F941::run($t2, $t3);
$t5 = ($t4 > (0.0));
if ($t5) { break 1; }
if (($addr = $l0 + 2712) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t7 = __loadI328U((($l0 + 2724) & 0xFFFFFFFF));
$t8 = F941::run($t6, $t7);
$t9 = ($t8 > (0.0));
if ($t9) { break 1; }
if (($addr = $l0 + 2728) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t11 = __loadI328U((($l0 + 2740) & 0xFFFFFFFF));
$t12 = F941::run($t10, $t11);
$t13 = ($t12 > (0.0));
if ($t13) { break 1; }
if (($addr = $l0 + 2744) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t15 = __loadI328U((($l0 + 2756) & 0xFFFFFFFF));
$t16 = F941::run($t14, $t15);
$t17 = ($t16 > (0.0));
if ($t17) { break 1; }
F508::run(($l1 + 16) & 0xFFFFFFFF, ($l0 + 1448) & 0xFFFFFFFF, 0.0);
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t19 = ($t18 !== 0);
if ($t19) { break 1; }
F508::run($l1, ($l0 + 1472) & 0xFFFFFFFF, 0.0);
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = (int)(($t20 !== 0));
} while (false);
$__bloodpdfEngineG0 = ($l1 + 32) & 0xFFFFFFFF;
return $l2;
}
}
