<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F936 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
$l3 = $l3 & 65535;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((((int)(($l1 === 0))) === 0))) { goto B5; }
$s0 = 0;
return $s0;
B5:
if ((((namespace\__loadI32($l0)) !== $l2))) { goto B12; }
if ((((namespace\__loadI3216U((($l0 + 4) & 0xFFFFFFFF))) === $l3))) { goto B11; }
B12:
$l1 = (\is_int($v64 = $l1 + -1) ? $v64 : namespace\__add64($l1, -1));
$l0 = ($l0 + 8) & 0xFFFFFFFF;
continue 1;
B11:
break;
}
return ((namespace\__loadI6416U($l0 + 6)) << (16 & 63)) | 1;
}
}
