<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2029 {
public static function run($l0, $l1) {
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l2 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$t1 = ((namespace\__loadI328U($l1)) + 4294967295) & 0xFFFFFFFF;
if ($t1 === 0) { goto B10; } elseif ($t1 === 1) { goto B9; } elseif ($t1 === 2) { goto B8; } elseif ($t1 === 3) { goto B8; } elseif ($t1 === 4) { goto B11; } elseif ($t1 === 5) { goto B11; } else { goto B8; }
B11:
$l3 = (namespace\__loadI64($l1 + 24));
$t3 = namespace\__loadI64($l1 + 16);
$l4 = namespace\__add64(((($l3 < -6917529027641081856)) ? (((($l3 >> 56) & 255)) & 31) : $t3), -4);
if ((((1 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B7; }
$l1 = ($l1 + 8) & 0xFFFFFFFF;
$t5 = ($l4 & 0xFFFFFFFF);
if ($t5 === 0) { goto B24; } elseif ($t5 === 1) { goto B25; } else { goto B24; }
B25:
$t6 = namespace\__loadI32($l1);
if ((((namespace\f21((($l3 < -6917529027641081856)) ? $l1 : $t6, 1053273, 5)) === 0))) { goto B23; }
goto B7;
B24:
$t9 = namespace\__loadI32($l1);
if ((((namespace\__loadI32(((($l3 < -6917529027641081856)) ? $l1 : $t9))) !== 1701273968))) { goto B7; }
B23:
$l3 = (namespace\__loadI64($l1 + 16));
namespace\__storeI64($l2 + 24, $l3);
namespace\__storeI64($l2 + 16, (namespace\__loadI64($l1 + 8)));
namespace\__storeI64($l2 + 8, (namespace\__loadI64($l1)));
if ((($l3 > 0))) { goto B47; }
if ((($l3 !== -5764607523034234880))) { goto B6; }
B47:
namespace\f73(($l2 + 8) & 0xFFFFFFFF);
$l3 = (namespace\__loadI64($l2 + 24));
goto B6;
B10:
namespace\__storeI64($l2 + 16, 4);
namespace\__storeI32($l2 + 12, 0);
namespace\__storeI32($l2 + 8, 1059077);
$l3 = 0;
goto B6;
B9:
namespace\__storeI64($l2 + 16, 5);
namespace\__storeI32($l2 + 12, 0);
namespace\__storeI32($l2 + 8, 1053273);
$l3 = 0;
goto B6;
B8:
$l3 = 0;
namespace\__storeI64($l2 + 12, 0);
namespace\__storeI32($l2 + 8, 1097744);
namespace\__storeI64($l2 + 20, 0);
namespace\__storeI32($l2 + 28, 0);
goto B6;
B7:
$l3 = 0;
namespace\__storeI64($l2 + 12, 0);
namespace\__storeI32($l2 + 8, 1097744);
namespace\__storeI64($l2 + 20, 0);
namespace\__storeI32($l2 + 28, 0);
B6:
namespace\__storeI64($l0 + 16, $l3);
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l2 + 16)));
namespace\__storeI64($l0, (namespace\__loadI64($l2 + 8)));
$__bloodpdfEngineG0 = ($l2 + 32) & 0xFFFFFFFF;
}
}
