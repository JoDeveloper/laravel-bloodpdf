<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1719 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0.0;
$l6 = 0.0;
$l7 = 0;
$l4 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
F1124::run(($l4 + 8) & 0xFFFFFFFF, $l3);
$t0 = __loadI3216U($l3 + 2828);
$t1 = F1230::run($l1, $l2, $t0);
__storeI328($l4 + 71, $t1 & 1);
$l5 = 32767.0;
do {
$t2 = __loadI328U($l3 + 2865);
$t3 = __loadF64($l3 + 2776);
$t4 = F1231::run($l1, $l2, $t2, $t3);
$t5 = F1217::run($t4 * (2000.0));
$l6 = $t5;
$t6 = ($l6 > (32767.0));
if ($t6) { break 1; }
$l7 = \unpack('q', \pack('e', $l6))[1];
$t7 = __ltu64(9218868437227405312, ($l7 & 9223372036854775807));
if ($t7) { break 1; }
$l5 = (($l6 < (32767.0))) ? $l6 : (\unpack('e', \pack('q', ($l7 | 4674736138332667904)))[1]);
} while (false);
$l3 = 32769;
do {
$t8 = ($l5 < (-32767.0));
if ($t8) { break 1; }
$l7 = \unpack('q', \pack('e', $l5))[1];
$t9 = __ltu64(9218868437227405312, ($l7 & 9223372036854775807));
if ($t9) { break 1; }
$l5 = (($l5 > (-32767.0))) ? $l5 : (\unpack('e', \pack('q', ($l7 & -4548635898522107904)))[1]);
$l3 = (($l5 != $l5)) ? 0 : (__sat_s32((__fmin((__fmax($l5, (-32768.0))), (32767.0)))));
} while (false);
__storeI3216($l4 + 58, $l3);
__copy($__bloodpdfEngineM, $l0, ($l4 + 8) & 0xFFFFFFFF, 72);
$__bloodpdfEngineG0 = ($l4 + 80) & 0xFFFFFFFF;
}
}
