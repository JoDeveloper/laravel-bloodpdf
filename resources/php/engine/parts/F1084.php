<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1084 {
public static function run($l0, $l1) {
if (((($l1 >= 0x80000000 ? $l1 - 0x100000000 : $l1) > namespace\__s32(4294967295)))) { goto B1; }
$s0 = 0;
return $s0;
B1:
if ((($l1 < 256))) { goto B7; }
namespace\f48(1256889152, 13);
namespace\__trap();
B7:
return (((namespace\__shru64((namespace\__loadI64((($l0 + (($l1 >> (3 & 31)) & 536870904)) & 0xFFFFFFFF))), $l1)) & 0xFFFFFFFF)) & 1;
}
}
