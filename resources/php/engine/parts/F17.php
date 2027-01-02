<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F17 {
public static function run($l0, $l1, $l2) {
$l3 = 22;
if ((((($l1 + 3221225471) & 0xFFFFFFFF) < 3221225475))) { goto B2; }
if ((((namespace\__popcnt($l1)) > 1))) { goto B2; }
$l3 = 12;
if (((($l2 >= 0x80000000 ? $l2 - 0x100000000 : $l2) < namespace\__s32(0)))) { goto B2; }
$l1 = (F3::run($l2, $l1));
if ((($l1 === 0))) { goto B2; }
namespace\__storeI32($l0, $l1);
$l3 = 0;
B2:
return $l3;
}
}
