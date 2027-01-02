<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2777 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
namespace\__storeI64($l3, $l4);
$l3 = (F2826::run($l1, $l2, $l3, 1));
namespace\__storeI328($l0, 0);
namespace\__storeI64($l0 + 32, (namespace\__loadI64($l5)));
namespace\__storeI64($l0 + 40, (namespace\__loadI64($l5 + 8)));
$l2 = (namespace\__loadI64($l5 + 16));
namespace\__storeI64($l0 + 48, $l2);
$l5 = $l3 & 255;
if ((($l2 > 0))) { goto B14; }
if ((($l2 !== -5764607523034234880))) { goto B13; }
B14:
namespace\f115(($l0 + 32) & 0xFFFFFFFF);
B13:
namespace\__storeI328($l0 + 64, $l5);
namespace\__storeI64($l0 + 56, $l4);
}
}
