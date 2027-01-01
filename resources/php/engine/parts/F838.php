<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F838 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9) {
$l10 = (namespace\__loadI64($l0 + 88));
$l11 = (namespace\f74(($l0 + 80) & 0xFFFFFFFF, 24, 3678439839));
namespace\__storeI64($l11 + 16, $l8);
namespace\__storeI64($l11 + 8, $l7);
namespace\__storeI32($l11 + 4, $l6);
namespace\__storeI32($l11, $l5);
namespace\__storeI32((namespace\f74(($l0 + 104) & 0xFFFFFFFF, 4, 3678439839)), $l9);
if (((((F540::run($l0, $l1, $l2, $l3, $l4, $l10)) & 1) === 0))) { goto B11; }
F840::run($l0);
B11:
return $l10;
}
}
