<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F103 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l8 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l8;
if (($addr = $l0 + 192) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l9 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l0 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l10 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l0 + 240) < 0 || $addr + 2 > $__bloodpdfEngineN) namespace\__oob($addr);
$l11 = (\unpack('v', $__bloodpdfEngineM, $addr)[1]);
if ((!(($l11 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B15; }
$l12 = ($l9 + ((($l11 * 20) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l12) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI64($l8 + 24, (\unpack('P', $__bloodpdfEngineM, $addr)[1]));
if (($addr = $l12 + 16) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI32($l8 + 40, (\unpack('V', $__bloodpdfEngineM, $addr)[1]));
if (($addr = $l12 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l13 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
namespace\__storeI64($l8 + 32, $l13);
if (((((($l13 & 0xFFFFFFFF)) & 65535) !== ($l3 & 65535)))) { goto B15; }
if ((((namespace\__loadF32($l8 + 24)) != $l1))) { goto B15; }
if (((((F104::run(($l8 + 38) & 0xFFFFFFFF, $l2)) & 1) === 0))) { goto B15; }
if (($addr = $l8 + 34) < 0 || $addr + 2 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((((\unpack('v', $__bloodpdfEngineM, $addr)[1]) & 65535) !== ($l4 & 65535)))) { goto B15; }
if (($addr = $l8 + 36) < 0 || $addr + 2 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((((\unpack('v', $__bloodpdfEngineM, $addr)[1]) & 65535) !== ($l5 & 65535)))) { goto B15; }
if ((((namespace\__loadF32($l8 + 28)) != $l6))) { goto B15; }
if (($addr = $l8 + 42) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((((\ord($__bloodpdfEngineM[$addr])) & 255) === ($l7 & 255)))) { goto B14; }
B15:
$l12 = ($l0 + 192) & 0xFFFFFFFF;
$l11 = ($l8 + 14) & 0xFFFFFFFF;
$l13 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l10 === $l13))) { goto B63; }
namespace\__storeI64($l8, (namespace\__loadI64($l9)));
namespace\__storeI32($l8 + 16, (namespace\__loadI32($l9 + 16)));
$l14 = (namespace\__loadI64($l9 + 8));
namespace\__storeI64($l8 + 8, $l14);
if (((((($l14 & 0xFFFFFFFF)) & 65535) !== ($l3 & 65535)))) { goto B76; }
if ((((namespace\__loadF32($l8)) != $l1))) { goto B76; }
if (((((F104::run($l11, $l2)) & 1) === 0))) { goto B76; }
if (((((namespace\__loadI3216U($l8 + 10)) & 65535) !== ($l4 & 65535)))) { goto B76; }
if (((((namespace\__loadI3216U($l8 + 12)) & 65535) !== ($l5 & 65535)))) { goto B76; }
if ((((namespace\__loadF32($l8 + 4)) != $l6))) { goto B76; }
if (((((namespace\__loadI328U($l8 + 18)) & 255) === ($l7 & 255)))) { goto B75; }
B76:
$l13 = (\is_int($v64 = $l13 + 1) ? $v64 : namespace\__add64($l13, 1));
$l9 = ($l9 + 20) & 0xFFFFFFFF;
continue 1;
B75:
break;
}
$l10 = $l13;
goto B62;
B63:
$l11 = 0;
if ((((65534 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B14; }
$l2 = (namespace\__loadI32($l2));
$l9 = (namespace\f74($l12, 20, 1214218441));
namespace\__storeI328($l9 + 18, $l7);
namespace\__storeI32($l9 + 14, $l2);
namespace\__storeI3216($l9 + 12, $l5);
namespace\__storeI3216($l9 + 10, $l4);
namespace\__storeI3216($l9 + 8, $l3);
namespace\__storeF32($l9 + 4, $l6);
namespace\__storeF32($l9, $l1);
B62:
$l11 = ($l10 & 0xFFFFFFFF);
namespace\__storeI3216($l0 + 240, $l11);
B14:
$__bloodpdfEngineG0 = ($l8 + 48) & 0xFFFFFFFF;
return $l11;
}
}
