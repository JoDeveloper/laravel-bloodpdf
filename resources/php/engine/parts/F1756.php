<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1756 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l2 = (\is_int($v64 = $l1 + 1) ? $v64 : namespace\__add64($l1, 1));
if ((($l2 === 0))) { goto B11; }
$l1 = (namespace\__loadI64($l0 + 16));
$t2 = namespace\__loadI64($l0 + 8);
$l3 = (int)(($l1 < -6917529027641081856));
$l4 = ($l3) ? (((($l1 >> 56) & 255)) & 31) : $t2;
$t3 = namespace\__loadI32($l0);
$l5 = ($l3) ? $l0 : $t3;
$l6 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l7 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l8 = $l2;
if (((($l6 >= 0x80000000 ? $l6 - 0x100000000 : $l6) < namespace\__s32(1)))) { goto B9; }
$l0 = ($l5 + (($l8 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l9 = $l7 & 255;
$l1 = $l8;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l1 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B9; }
$l3 = (namespace\__loadI328U($l0));
if ((($l9 === 0))) { goto B34; }
$l2 = (\is_int($v64 = $l1 + 1) ? $v64 : namespace\__add64($l1, 1));
if ((($l3 !== 92))) { goto B44; }
$l0 = ($l0 + 2) & 0xFFFFFFFF;
$l1 = (\is_int($v64 = $l1 + 2) ? $v64 : namespace\__add64($l1, 2));
if (((($l2 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { continue 1; }
B44:
break;
}
$l7 = (($l3 === $l9)) ? 0 : $l7;
continue 1;
B34:
$l2 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
if ((($l3 !== 92))) { goto B58; }
if ((!(($l2 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B58; }
$l2 = (\is_int($v64 = $l8 + 2) ? $v64 : namespace\__add64($l8, 2));
continue 2;
B58:
$l7 = $l3;
if ((($l3 === 34))) { continue 1; }
$l7 = $l3;
if ((($l3 === 39))) { continue 1; }
break;
}
$t14 = ($l3 + 4294967173) & 0xFFFFFFFF;
if ($t14 === 0) { goto B75; } elseif ($t14 === 1) { continue 1; } elseif ($t14 === 2) { goto B74; } else { continue 1; }
B75:
$l0 = ($l6 + 1) & 0xFFFFFFFF;
if (((($l0 >= 0x80000000 ? $l0 - 0x100000000 : $l0) < ($l6 >= 0x80000000 ? $l6 - 0x100000000 : $l6)))) { goto B10; }
$l6 = $l0;
continue 1;
B74:
$l6 = ($l6 + 4294967295) & 0xFFFFFFFF;
if (($l6)) { continue 1; }
break;
}
$s0 = $l8;
return $s0;
B11:
namespace\f45(181599971, 6);
namespace\__trap();
B10:
namespace\f45(181599971, 101);
namespace\__trap();
B9:
return $l4;
}
}
