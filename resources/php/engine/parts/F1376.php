<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1376 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l3 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l4 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = (int)(($l4 < -6917529027641081856));
$l6 = ($l5) ? (((($l4 >> 56) & 255)) & 31) : $t1;
if ((($l1 > 13))) { goto B21; }
if (($addr = $l2) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = ($l5) ? $l2 : $t3;
$l4 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l4 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B20; }
if ((((namespace\__loadI328U((($l7 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF))) > 126))) { goto B32; }
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : namespace\__add64($l4, 1));
continue 1;
B32:
F120::run($l3, $l2, $l4);
$l8 = 0;
$l5 = (namespace\__loadI32($l3));
$l4 = (namespace\__loadI64($l3 + 8));
if (((F2327::run($l2, $l5, $l4)) & 1)) { goto B19; }
if ((($l5 < 32))) { continue 1; }
if (((F82::run($l5)) & 1)) { continue 1; }
if (((F1302::run($l0, $l1, $l5)) & 1)) { continue 1; }
goto B19;
}
B21:
$t16 = namespace\__loadI64($l0 + 32);
$l5 = ($l1 + 4294967282) & 0xFFFFFFFF;
if ((!(($l5 ^ \PHP_INT_MIN) < ($t16 ^ \PHP_INT_MIN)))) { goto B59; }
$t18 = namespace\__loadI32($l2);
$l7 = (($l4 < -6917529027641081856)) ? $l2 : $t18;
$l4 = 0;
$l1 = ((namespace\__loadI32($l0 + 24)) + ((($l5 * 1624) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l0 = ($l1 + 384) & 0xFFFFFFFF;
$l9 = ($l1 + 376) & 0xFFFFFFFF;
$l10 = (namespace\__loadI328U((($l1 + 783) & 0xFFFFFFFF))) & 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l4 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B20; }
$l5 = (namespace\__loadI328S((($l7 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF)));
if (((($l5 >= 0x80000000 ? $l5 - 0x100000000 : $l5) < namespace\__s32(0)))) { goto B81; }
if ((($l5 <= 31))) { goto B79; }
if ((($l5 === 127))) { goto B80; }
if (($l10)) { goto B79; }
$t27 = namespace\__loadI64($l0);
if ((!namespace\__ltu64(($l5 & 255), $t27))) { goto B78; }
if ((((namespace\__loadI3216U((((namespace\__loadI32($l9)) + ((($l5 & 255) << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF))) === 0))) { goto B59; }
goto B79;
B81:
F120::run(($l3 + 16) & 0xFFFFFFFF, $l2, $l4);
$l8 = 0;
$l5 = (namespace\__loadI32($l3 + 16));
$l4 = (namespace\__loadI64($l3 + 24));
if (((F2327::run($l2, $l5, $l4)) & 1)) { goto B19; }
if (((F82::run($l5)) & 1)) { continue 1; }
if (((((F79::run($l1, $l5)) & 65535) === 0))) { goto B19; }
continue 1;
B80:
if (((((namespace\__loadI64($l0)) ^ \PHP_INT_MIN) < (128 ^ \PHP_INT_MIN)))) { goto B73; }
if ((((namespace\__loadI3216U((((namespace\__loadI32($l9)) + 254) & 0xFFFFFFFF))) === 0))) { goto B59; }
B79:
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : namespace\__add64($l4, 1));
continue 1;
B78:
break;
}
namespace\f48(1951087051, 61);
namespace\__trap();
B73:
namespace\f48(1951087051, 73);
namespace\__trap();
B59:
$l8 = 0;
goto B19;
B20:
$l8 = 1;
B19:
$__bloodpdfEngineG0 = ($l3 + 32) & 0xFFFFFFFF;
return $l8;
}
}
