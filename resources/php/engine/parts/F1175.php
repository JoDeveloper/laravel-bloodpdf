<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1175 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0.0;
$l6 = 0.0;
$l4 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
F1205::run(($l4 + 8) & 0xFFFFFFFF, $l3);
if (($addr = $l3 + 3012) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t1 = F1265::run($l1, $l2, $t0);
__storeI328($l4 + 70, $t1 & 1);
$l5 = 32767.0;
do {
if (($addr = $l3 + 3049) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t2 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l3 + 2952) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t4 = F1347::run($l1, $l2, $t2, $t3);
$t5 = F1251::run($t4 * (2000.0));
$l6 = $t5;
$t6 = ($l6 > (32767.0));
if ($t6) { break 1; }
$l5 = 32767.0;
$t7 = ($l6 != $l6);
if ($t7) { break 1; }
$l5 = 32767.0;
$t8 = ($l6 == (32767.0));
if ($t8) { break 1; }
$l5 = -32767.0;
$t9 = ($l6 < (-32767.0));
if ($t9) { break 1; }
$l5 = $l6;
$t10 = ($l6 != (-32767.0));
if ($t10) { break 1; }
$l5 = -32767.0;
} while (false);
__storeI3216($l4 + 58, (($l5 != $l5)) ? 0 : (__sat_s32((__fmin((__fmax($l5, (-32768.0))), (32767.0))))));
__copy($__bloodpdfEngineM, $l0, ($l4 + 8) & 0xFFFFFFFF, 72);
$__bloodpdfEngineG0 = ($l4 + 80) & 0xFFFFFFFF;
}
}
