<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2729 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
$l4 = 0;
$l2 = namespace\__u64tof($l0);
$l3 = (int)(((9007199254740992 ^ \PHP_INT_MIN) < ($l0 ^ \PHP_INT_MIN)));
if (($l3)) { goto B5; }
if ((namespace\__ltu64(((\is_int($v64 = $l1 + 22) ? $v64 : namespace\__add64($l1, 22))), 45))) { goto B4; }
B5:
if (($l3)) { goto B15; }
if ((namespace\__ltu64(((\is_int($v64 = $l1 + -23) ? $v64 : namespace\__add64($l1, -23))), 15))) { goto B14; }
B15:
if ((($l1 >= 0))) { goto B13; }
$l1 = (\is_int($v64 = 0 - $l1) ? $v64 : namespace\__sub64(0, $l1));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l1 < 23))) { goto B28; }
if ((($l2 > (0.0)))) { goto B27; }
B28:
$l1 = (($l1 < 22)) ? $l1 : 22;
if ((!((22 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)))) { goto B24; }
namespace\f48(1763545609, 125);
namespace\__trap();
B27:
$l2 = namespace\__fdiv($l2, (1.0E+22));
$l1 = (\is_int($v64 = $l1 + -22) ? $v64 : namespace\__add64($l1, -22));
continue 1;
}
B24:
$t8 = namespace\__loadF64((((((($l1 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF) + 1288128) & 0xFFFFFFFF));
$s0 = namespace\__fdiv($l2, $t8);
return $s0;
B14:
$l4 = namespace\__sat_u64((namespace\__loadF64((((((($l1 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF) + 1287952) & 0xFFFFFFFF))));
if ((($l4 === 0))) { goto B12; }
if ((namespace\__ltu64((namespace\__divu64(9007199254740992, $l4)), $l0))) { goto B13; }
$s0 = (namespace\__u64tof(((\is_int($v64 = $l4 * $l0) ? $v64 : namespace\__mul64($l4, $l0))))) * (1.0E+22);
return $s0;
B13:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l1 < 23))) { goto B59; }
if ((((((int)(($l2 > (INF)))) | ((int)(($l2 < (INF))))) !== 1))) { goto B64; }
$l2 = $l2 * (1.0E+22);
$l1 = (\is_int($v64 = $l1 + -22) ? $v64 : namespace\__add64($l1, -22));
continue 1;
B64:
break;
}
$l3 = 22;
goto B58;
B59:
$l3 = ($l1 & 0xFFFFFFFF);
B58:
$t14 = namespace\__loadF64((((($l3 << (3 & 31)) & 0xFFFFFFFF) + 1288128) & 0xFFFFFFFF));
$s0 = $l2 * $t14;
return $s0;
B12:
F46::run(1763545609, 48);
namespace\__trap();
B4:
$l3 = ($l1 & 0xFFFFFFFF);
if ((($l1 < 0))) { goto B86; }
$s0 = (namespace\__loadF64((((($l3 << (3 & 31)) & 0xFFFFFFFF) + 1288128) & 0xFFFFFFFF))) * $l2;
return $s0;
B86:
$t17 = namespace\__loadF64(((1288128 - (($l3 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
return namespace\__fdiv($l2, $t17);
}
}
