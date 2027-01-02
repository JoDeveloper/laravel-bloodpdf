<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1979 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
if ((((namespace\__loadI328U($l3 + 228)) !== 1))) { goto B10; }
$l4 = ($l3 + 96) & 0xFFFFFFFF;
$l5 = 0;
$l6 = 16;
$l7 = 0;
$l8 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l6 === 0))) { goto B9; }
$l8 = (F2526::run($l0, $l1, $l2)) | (($l8 << (1 & 31)) & 0xFFFFFFFF);
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : namespace\__add64($l6, -1));
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$l9 = (namespace\__loadI32($l4));
$l10 = ($l4 + 4) & 0xFFFFFFFF;
$l4 = $l10;
if (((($l9 >= 0x80000000 ? $l9 - 0x100000000 : $l9) < namespace\__s32(0)))) { continue 1; }
$l4 = $l10;
if (((($l8 >= 0x80000000 ? $l8 - 0x100000000 : $l8) > ($l9 >= 0x80000000 ? $l9 - 0x100000000 : $l9)))) { continue 1; }
break;
}
$l9 = ($l3 + (($l7 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l4 = (namespace\__loadI32((($l9 + 24) & 0xFFFFFFFF)));
$t8 = (int)((($l4 >= 0x80000000 ? $l4 - 0x100000000 : $l4) > namespace\__s32(0)));
$l4 = ($l8 - $l4) & 0xFFFFFFFF;
if ((($t8 !== ((int)((($l4 >= 0x80000000 ? $l4 - 0x100000000 : $l4) < ($l8 >= 0x80000000 ? $l8 - 0x100000000 : $l8))))))) { goto B39; }
$l8 = (namespace\__loadI32((($l9 + 160) & 0xFFFFFFFF)));
$t11 = (int)((($l4 >= 0x80000000 ? $l4 - 0x100000000 : $l4) < namespace\__s32(0)));
$l4 = ($l8 + $l4) & 0xFFFFFFFF;
if ((($t11 !== ((int)((($l4 >= 0x80000000 ? $l4 - 0x100000000 : $l4) < ($l8 >= 0x80000000 ? $l8 - 0x100000000 : $l8))))))) { goto B38; }
$t13 = namespace\__loadI64($l3 + 8);
if ((!namespace\__ltu64((($l4 >= 0x80000000 ? $l4 - 0x100000000 : $l4)), $t13))) { goto B10; }
$s0 = (namespace\__loadI328U((((namespace\__loadI32($l3)) + $l4) & 0xFFFFFFFF)));
return $s0;
B39:
namespace\f45(1614734998, 45);
namespace\__trap();
B38:
namespace\f45(1614734998, 40);
namespace\__trap();
B10:
$l5 = 0;
B9:
return $l5;
}
}
