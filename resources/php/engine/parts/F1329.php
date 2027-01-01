<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1329 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0.0;
$l5 = 0;
if ((($l1 > 7))) { goto B8; }
$l6 = ((namespace\__mul32(((($l1 < 4)) ? ($l1 & 1) : (($l1 + 4294967294) & 0xFFFFFFFF)), 224)) + 1225800) & 0xFFFFFFFF;
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l7 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l1 = (int)(($l7 < -6917529027641081856));
$l7 = ($l1) ? (((($l7 >> 56) & 255)) & 31) : $t2;
if (($addr = $l2) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = ($l1) ? $l2 : $t3;
$l8 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l7 === 0))) { goto B24; }
if (($addr = $l1) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l2 = (\ord($__bloodpdfEngineM[$addr]));
if (((((($l2 + 4294967169) & 0xFFFFFFFF) & 255) < 161))) { goto B8; }
$l2 = (namespace\__loadI328U((((($l6 + $l2) & 0xFFFFFFFF) + 4294967264) & 0xFFFFFFFF)));
if ((($l2 >= 70))) { goto B23; }
$l7 = (\is_int($v64 = $l7 + -1) ? $v64 : namespace\__add64($l7, -1));
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$t9 = namespace\__loadI3216U((((($l2 << (1 & 31)) & 0xFFFFFFFF) + 1227144) & 0xFFFFFFFF));
$l8 = $l8 + ($l4 + ($l3 * (namespace\__fdiv(((float)$t9), (1000.0)))));
continue 1;
}
B24:
$l7 = \unpack('q', \pack('e', $l8))[1];
$l5 = 1;
goto B7;
B23:
namespace\f48(686070622, 44);
namespace\__trap();
B8:
$l7 = 0;
B7:
namespace\__storeI64($l0 + 8, $l7);
namespace\__storeI64($l0, $l5);
}
}
