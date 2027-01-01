<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1613 {
public static function run($l0, $l1, $l2) {
$l5 = 0;
$l3 = ($l2 >= 0x80000000 ? $l2 - 0x100000000 : $l2);
$l4 = $l0;
if (($l1)) { goto B3; }
$s0 = (int)(($l4 === $l3));
return $s0;
B3:
$l5 = ($l1 >= 0x80000000 ? $l1 - 0x100000000 : $l1);
$l3 = (\is_int($v64 = $l4 - $l3) ? $v64 : namespace\__sub64($l4, $l3));
if (((($l1 >= 0x80000000 ? $l1 - 0x100000000 : $l1) < namespace\__s32(1)))) { goto B13; }
if ((($l3 > -1))) { goto B12; }
goto B11;
B13:
if ((($l3 >= 1))) { goto B11; }
$s0 = (int)(((namespace\__remu64(((\is_int($v64 = 0 - $l3) ? $v64 : namespace\__sub64(0, $l3))), ((\is_int($v64 = 0 - $l5) ? $v64 : namespace\__sub64(0, $l5))))) === 0));
return $s0;
B12:
$s0 = (int)(((namespace\__remu64($l3, $l5)) === 0));
return $s0;
B11:
return 0;
}
}
