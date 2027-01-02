<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2821 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineG0;
$l7 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
F2823::run($l0, $l1, $l2, $l3, $l4, $l5);
if ((((namespace\__loadI328U($l0)) === 0))) { goto B5; }
$l5 = (namespace\__loadI64($l0 + 56));
namespace\__storeI64($l7 + 40, $l5);
namespace\__storeI64($l7 + 32, (namespace\__loadI64($l0 + 48)));
namespace\__storeI64($l7 + 24, (namespace\__loadI64($l0 + 40)));
$l3 = ($l0 + 40) & 0xFFFFFFFF;
$t6 = ((namespace\__loadI328U($l0 + 72)) + 4294967285) & 0xFFFFFFFF;
if ($t6 === 0) { goto B21; } elseif ($t6 === 1) { goto B20; } elseif ($t6 === 2) { goto B22; } else { goto B20; }
B22:
if ((($l5 < 1))) { goto B18; }
goto B19;
B21:
if ((($l5 >= 1))) { goto B19; }
goto B18;
B20:
namespace\__storeI64($l7 + 16, (namespace\__loadI64($l7 + 40)));
namespace\__storeI64($l7 + 8, (namespace\__loadI64($l7 + 32)));
namespace\__storeI64($l7, (namespace\__loadI64($l7 + 24)));
goto B17;
B19:
namespace\f64(($l7 + 24) & 0xFFFFFFFF);
B18:
$l5 = (namespace\__loadI64($l6 + 16));
namespace\__storeI64($l7 + 16, $l5);
namespace\__storeI64($l7 + 8, (namespace\__loadI64($l6 + 8)));
namespace\__storeI64($l7, (namespace\__loadI64($l6)));
if ((($l5 > 0))) { goto B52; }
if ((($l5 !== -5764607523034234880))) { goto B17; }
B52:
namespace\f115($l7);
B17:
namespace\__storeI64($l3 + 16, (namespace\__loadI64($l7 + 16)));
namespace\__storeI64($l3 + 8, (namespace\__loadI64($l7 + 8)));
namespace\__storeI64($l3, (namespace\__loadI64($l7)));
namespace\__storeI328($l0, 1);
B5:
$__bloodpdfEngineG0 = ($l7 + 48) & 0xFFFFFFFF;
}
}
