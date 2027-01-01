<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2170 {
public static function run($l0) {
global $__bloodpdfEngineTicks;
$l5 = 0;
$l1 = (namespace\__loadI64($l0 + 16));
$t1 = namespace\__loadI64($l0 + 8);
$l2 = (int)(($l1 < -6917529027641081856));
$l3 = ($l2) ? (((($l1 >> 56) & 255)) & 31) : $t1;
$t2 = namespace\__loadI32($l0);
$l4 = ($l2) ? $l0 : $t2;
$l1 = 0;
$l2 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l0 = ($l4 + (($l1 & 0xFFFFFFFF))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l3 !== $l1))) { goto B19; }
$l1 = $l3;
goto B13;
B19:
$l1 = (\is_int($v64 = $l1 + 1) ? $v64 : namespace\__add64($l1, 1));
$l5 = (namespace\__loadI328U($l0));
$t5 = ($l5 + 4294967256) & 0xFFFFFFFF;
if ($t5 === 0) { goto B28; } elseif ($t5 === 1) { goto B27; } else { goto B26; }
B28:
$l0 = ($l2 + 1) & 0xFFFFFFFF;
if (((($l0 >= 0x80000000 ? $l0 - 0x100000000 : $l0) < ($l2 >= 0x80000000 ? $l2 - 0x100000000 : $l2)))) { goto B12; }
$l2 = $l0;
continue 2;
B27:
$l2 = ($l2 - ((int)((($l2 >= 0x80000000 ? $l2 - 0x100000000 : $l2) > namespace\__s32(0))))) & 0xFFFFFFFF;
continue 2;
B26:
$l0 = ($l0 + 1) & 0xFFFFFFFF;
if ((($l5 !== 44))) { continue 1; }
if (($l2)) { continue 1; }
break;
}
break;
}
$l1 = (\is_int($v64 = $l1 + -1) ? $v64 : namespace\__add64($l1, -1));
B13:
$s0 = (int)((($l1 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)));
return $s0;
B12:
namespace\f45(1772133022, 17);
namespace\__trap();
}
}
