<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1043 {
public static function run($l0) {
global $__bloodpdfEngineTicks;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l1 = (namespace\__loadI64($l0 + 16));
$t1 = namespace\__loadI64($l0 + 8);
$l2 = (int)(($l1 < -6917529027641081856));
$l1 = ($l2) ? (((($l1 >> 56) & 255)) & 31) : $t1;
if ((($l1 !== 0))) { goto B7; }
$l3 = 4294967295;
goto B6;
B7:
$l3 = 4294967295;
$t3 = namespace\__loadI32($l0);
$l4 = ($l2) ? $l0 : $t3;
$t4 = namespace\__loadI648U($l4);
$t5 = namespace\__loadI648U((($l4 + ((((($l1 >> 1) & 9223372036854775807)) & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t6 = namespace\__loadI648U((((($l4 + (($l1 & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4294967295) & 0xFFFFFFFF));
$l5 = namespace\__add64((namespace\__add64((namespace\__add64(((\is_int($v64 = $l1 * 67) ? $v64 : namespace\__mul64($l1, 67))), $t4)), ((\is_int($v64 = $t5 * 31) ? $v64 : namespace\__mul64($t5, 31))))), ((\is_int($v64 = $t6 * 7) ? $v64 : namespace\__mul64($t6, 7))));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l5 = $l5 & 511;
$l0 = ($l5 & 0xFFFFFFFF);
$l2 = ($l0 << (1 & 31)) & 0xFFFFFFFF;
$l6 = (namespace\__loadI3216U((($l2 + 1242200) & 0xFFFFFFFF)));
if ((($l6 === 0))) { goto B6; }
$t9 = namespace\__loadI648U((($l0 + 1243224) & 0xFFFFFFFF));
if ((($l1 !== $t9))) { goto B35; }
$l0 = (namespace\__loadI3216U((($l2 + 1241176) & 0xFFFFFFFF)));
if ((!namespace\__ltu64(((\is_int($v64 = $l1 + $l0) ? $v64 : namespace\__add64($l1, $l0))), 2699))) { goto B34; }
if (((((F867::run(($l0 + 1081569) & 0xFFFFFFFF, $l1, $l4, $l1)) & 1) === 0))) { goto B35; }
$s0 = ($l6 + 4294967295) & 0xFFFFFFFF;
return $s0;
B35:
$l5 = (\is_int($v64 = $l5 + 1) ? $v64 : namespace\__add64($l5, 1));
continue 1;
B34:
break;
}
namespace\f48(1389916400, 41);
namespace\__trap();
B6:
return $l3;
}
}
