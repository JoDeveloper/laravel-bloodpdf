<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1631 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l2 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
namespace\f99($l0, 40);
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l3 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = (int)(($l3 < -6917529027641081856));
$l5 = ($l4) ? (((($l3 >> 56) & 255)) & 31) : $t1;
$l3 = $l5;
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = ($l4) ? $l1 : $t2;
$l1 = $l6;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l3 === 0))) { goto B23; }
if (($addr = $l1) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l4 = (\ord($__bloodpdfEngineM[$addr]));
if (((((($l4 + 4294967169) & 0xFFFFFFFF) & 255) < 161))) { goto B28; }
$l4 = $l4 & 255;
if ((((($l4 + 4294967256) & 0xFFFFFFFF) < 2))) { goto B28; }
$l3 = (\is_int($v64 = $l3 + -1) ? $v64 : namespace\__add64($l3, -1));
$l1 = ($l1 + 1) & 0xFFFFFFFF;
if ((($l4 !== 92))) { continue 1; }
B28:
break;
}
namespace\__storeI64($l2 + 24, 0);
namespace\__storeI64($l2 + 16, $l5);
namespace\__storeI32($l2 + 8, $l6);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l1 = (F719::run(($l2 + 8) & 0xFFFFFFFF));
if ((($l1 === 1114112))) { goto B22; }
F1632::run($l0, $l1);
continue 1;
}
B23:
namespace\f98($l0, $l6, $l5);
B22:
namespace\f99($l0, 41);
$__bloodpdfEngineG0 = ($l2 + 32) & 0xFFFFFFFF;
}
}
