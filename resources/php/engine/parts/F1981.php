<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1981 {
public static function run($l0, $l1) {
if (((($l0 >= 0x80000000 ? $l0 - 0x100000000 : $l0) < namespace\__s32(((1 << ((($l1 + 4294967295) & 0xFFFFFFFF) & 31)) & 0xFFFFFFFF))))) { goto B0; }
$s0 = $l0;
return $s0;
B0:
$l1 = (4294967295 << ($l1 & 31)) & 0xFFFFFFFF;
$t1 = (int)((($l1 >= 0x80000000 ? $l1 - 0x100000000 : $l1) < namespace\__s32(4294967295)));
$l1 = ((($l0 + $l1) & 0xFFFFFFFF) + 1) & 0xFFFFFFFF;
if ((($t1 !== ((int)((($l1 >= 0x80000000 ? $l1 - 0x100000000 : $l1) < ($l0 >= 0x80000000 ? $l0 - 0x100000000 : $l0))))))) { goto B6; }
$s0 = $l1;
return $s0;
B6:
namespace\f45(1688982099, 19);
namespace\__trap();
}
}
