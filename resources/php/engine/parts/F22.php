<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F22 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l2 = \unpack('q', \pack('e', $l1))[1];
$l3 = $l2 << (1 & 63);
if ((namespace\__ltu64(((\is_int($v64 = $l3 + 9007199254740991) ? $v64 : namespace\__add64($l3, 9007199254740991))), 9007199254740992))) { goto B7; }
$l4 = \unpack('q', \pack('e', $l0))[1];
$l5 = ((((($l4 >> 52) & 4095)) & 0xFFFFFFFF)) & 2047;
if ((($l5 !== 2047))) { goto B6; }
B7:
$l0 = $l0 * $l1;
$s0 = namespace\__fdiv($l0, $l0);
return $s0;
B6:
$l6 = $l4 << (1 & 63);
if (((($l3 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B23; }
if ((($l6 !== $l3))) { goto B22; }
goto B21;
B23:
$l7 = ((((($l2 >> 52) & 4095)) & 0xFFFFFFFF)) & 2047;
$l3 = $l4 & 4503599627370495;
if (($l5)) { goto B34; }
$l6 = namespace\__clz64($l3);
$l5 = (12 - (($l6 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l3 = $l3 << ((((\is_int($v64 = $l6 + 4294967285) ? $v64 : namespace\__add64($l6, 4294967285))) & 4294967295) & 63);
goto B33;
B34:
$l3 = $l3 | 4503599627370496;
B33:
$l2 = $l2 & 4503599627370495;
if (($l7)) { goto B46; }
$l6 = namespace\__clz64($l2);
$l7 = (12 - (($l6 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l2 = $l2 << ((((\is_int($v64 = $l6 + 4294967285) ? $v64 : namespace\__add64($l6, 4294967285))) & 4294967295) & 63);
goto B45;
B46:
$l2 = $l2 | 4503599627370496;
B45:
$l6 = $l4 & (PHP_INT_MIN);
$l8 = ((($l5 >= 0x80000000 ? $l5 - 0x100000000 : $l5) < ($l7 >= 0x80000000 ? $l7 - 0x100000000 : $l7))) ? $l5 : $l7;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((($l5 >= 0x80000000 ? $l5 - 0x100000000 : $l5) <= ($l7 >= 0x80000000 ? $l7 - 0x100000000 : $l7)))) { goto B58; }
if ((($l3 === $l2))) { goto B21; }
$l4 = (\is_int($v64 = $l3 - $l2) ? $v64 : namespace\__sub64($l3, $l2));
$l3 = ((($l4 < 0)) ? $l3 : $l4) << (1 & 63);
$l5 = ($l5 + 4294967295) & 0xFFFFFFFF;
continue 1;
}
B58:
if ((($l3 === $l2))) { goto B21; }
$l2 = (\is_int($v64 = $l3 - $l2) ? $v64 : namespace\__sub64($l3, $l2));
$l3 = (($l2 < 0)) ? $l3 : $l2;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((((4503599627370495 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B75; }
$l8 = ($l8 + 4294967295) & 0xFFFFFFFF;
$l3 = $l3 << (1 & 63);
continue 1;
}
B75:
if (((($l8 >= 0x80000000 ? $l8 - 0x100000000 : $l8) < namespace\__s32(1)))) { goto B86; }
$l3 = ($l8 << (52 & 63)) | ((\is_int($v64 = $l3 + -4503599627370496) ? $v64 : namespace\__add64($l3, -4503599627370496)));
goto B85;
B86:
$l3 = namespace\__shru64($l3, (((1 - $l8) & 0xFFFFFFFF)));
B85:
$l0 = \unpack('e', \pack('q', ($l3 | $l6)))[1];
B22:
$s0 = $l0;
return $s0;
B21:
return $l0 * (0.0);
}
}
