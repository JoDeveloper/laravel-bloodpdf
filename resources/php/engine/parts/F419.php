<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F419 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l9 = 0;
$l10 = 0;
$l2 = (namespace\__loadI64($l1 + 16));
$t1 = namespace\__loadI64($l1 + 8);
$l3 = (int)(($l2 < -6917529027641081856));
$l4 = ($l3) ? (((($l2 >> 56) & 255)) & 31) : $t1;
$l5 = ($l4 & 0xFFFFFFFF);
$t2 = namespace\__loadI32($l1);
$l6 = ($l3) ? $l1 : $t2;
$l7 = (namespace\__loadI64($l0 + 224));
$l8 = 0;
$l1 = 0;
$l2 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l7 === $l2))) { goto B17; }
$l3 = ((namespace\__loadI32($l0 + 216)) + $l1) & 0xFFFFFFFF;
$l9 = (namespace\__loadI64((($l3 + 16) & 0xFFFFFFFF)));
$t7 = namespace\__loadI64((($l3 + 8) & 0xFFFFFFFF));
$l10 = (int)(($l9 < -6917529027641081856));
if ((((($l10) ? (((($l9 >> 56) & 255)) & 31) : $t7) !== $l4))) { goto B23; }
if ((($l4 === 0))) { goto B22; }
$t10 = namespace\__loadI32($l3);
if ((((namespace\f21(($l10) ? $l3 : $t10, $l6, $l5)) === 0))) { goto B22; }
B23:
$l2 = (\is_int($v64 = $l2 + 1) ? $v64 : namespace\__add64($l2, 1));
$l1 = ($l1 + 24) & 0xFFFFFFFF;
continue 1;
B22:
break;
}
$l4 = (namespace\__loadI64($l0 + 152));
$l8 = 0;
$l1 = 27;
$l5 = (($l2 & 0xFFFFFFFF)) & 65535;
$l2 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l9 = $l2;
if ((($l4 === $l9))) { goto B17; }
$l2 = (\is_int($v64 = $l9 + 1) ? $v64 : namespace\__add64($l9, 1));
if (($addr = $l0 + 144) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l3 = ((\unpack('V', $__bloodpdfEngineM, $addr)[1]) + $l1) & 0xFFFFFFFF;
$l10 = ($l1 + 28) & 0xFFFFFFFF;
$l1 = $l10;
if ((((namespace\__loadI328U((($l3 + 4294967295) & 0xFFFFFFFF))) !== 1))) { continue 1; }
$l1 = $l10;
if (($addr = $l3) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((\ord($__bloodpdfEngineM[$addr])) & 1)) { continue 1; }
$l1 = $l10;
if (((((namespace\__loadI3216U((($l3 + 4294967293) & 0xFFFFFFFF))) & 65535) !== $l5))) { continue 1; }
break;
}
$l8 = ($l9 << (32 & 63)) | 1;
B17:
return $l8;
}
}
