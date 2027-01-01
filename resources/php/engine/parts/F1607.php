<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1607 {
public static function run($l0, $l1, $l2) {
if (($l1)) { goto B0; }
$s0 = (int)(($l0 === $l2));
return $s0;
B0:
$t1 = (int)((($l0 >= 0x80000000 ? $l0 - 0x100000000 : $l0) < ($l2 >= 0x80000000 ? $l2 - 0x100000000 : $l2)));
$l2 = ($l0 - $l2) & 0xFFFFFFFF;
if ((($t1 !== ((int)((($l2 >= 0x80000000 ? $l2 - 0x100000000 : $l2) < namespace\__s32(0))))))) { goto B10; }
if (((($l1 >= 0x80000000 ? $l1 - 0x100000000 : $l1) < namespace\__s32(1)))) { goto B15; }
if (((($l2 >= 0x80000000 ? $l2 - 0x100000000 : $l2) > namespace\__s32(4294967295)))) { goto B9; }
goto B6;
B15:
if (((($l2 >= 0x80000000 ? $l2 - 0x100000000 : $l2) >= namespace\__s32(1)))) { goto B6; }
if ((($l2 === 2147483648))) { goto B8; }
if ((($l1 === 2147483648))) { goto B7; }
$s0 = (int)(((namespace\__remu(((0 - $l2) & 0xFFFFFFFF), ((0 - $l1) & 0xFFFFFFFF))) === 0));
return $s0;
B10:
namespace\f45(1244961753, 14);
namespace\__trap();
B9:
$s0 = (int)(((namespace\__remu($l2, $l1)) === 0));
return $s0;
B8:
namespace\f45(1244961753, 36);
namespace\__trap();
B7:
namespace\f45(1244961753, 38);
namespace\__trap();
B6:
return 0;
}
}
