<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1367 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l7 = 0;
$l3 = ($__bloodpdfEngineG0 - 128) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$l4 = 0;
$l5 = (namespace\__loadI64($l1 + 16));
$t1 = namespace\__loadI64($l1 + 8);
$l6 = (($l5 < -6917529027641081856)) ? (((($l5 >> 56) & 255)) & 31) : $t1;
if ((($l6 !== 0))) { goto B8; }
$l1 = 0;
$l2 = 1098293;
$l5 = 0;
goto B7;
B8:
$l7 = $l2 & 255;
if ((($l7 > 5))) { goto B20; }
if ((((((1 << ($l7 & 31)) & 0xFFFFFFFF) & 44) === 0))) { goto B20; }
if (((namespace\f325($l1, 1222864)) & 1)) { goto B26; }
$l5 = (namespace\__loadI64($l1 + 16));
namespace\__storeI64($l3 + 72, $l5);
namespace\__storeI64($l3 + 64, (namespace\__loadI64($l1 + 8)));
namespace\__storeI64($l3 + 56, (namespace\__loadI64($l1)));
if ((($l5 > 0))) { goto B38; }
if ((($l5 !== -5764607523034234880))) { goto B37; }
B38:
namespace\f115(($l3 + 56) & 0xFFFFFFFF);
$l5 = (namespace\__loadI64($l3 + 72));
B37:
$l4 = (namespace\__loadI64($l3 + 64));
$l1 = (namespace\__loadI32($l3 + 60));
$l2 = (namespace\__loadI32($l3 + 56));
goto B7;
B26:
namespace\f93(($l3 + 104) & 0xFFFFFFFF, $l6);
namespace\__storeI64($l3 + 96, 0);
namespace\__storeI64($l3 + 88, $l6);
$t16 = namespace\__loadI32($l1);
namespace\__storeI32($l3 + 80, (($l5 < -6917529027641081856)) ? $l1 : $t16);
$l1 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l2 = (F728::run(($l3 + 80) & 0xFFFFFFFF));
$t18 = ($l2 + 4294967286) & 0xFFFFFFFF;
if ($t18 === 0) { goto B65; } elseif ($t18 === 1) { goto B66; } elseif ($t18 === 2) { goto B66; } elseif ($t18 === 3) { goto B68; } else { goto B67; }
B68:
namespace\f95(($l3 + 104) & 0xFFFFFFFF, 10);
$l1 = 1;
continue 1;
B67:
if ((($l2 === 1114112))) { goto B62; }
B66:
F1070::run(($l3 + 104) & 0xFFFFFFFF, $l2);
$l1 = 0;
continue 1;
B65:
$l2 = $l1 & 1;
$l1 = 0;
if (($l2)) { continue 1; }
namespace\f95(($l3 + 104) & 0xFFFFFFFF, 10);
$l1 = 0;
continue 1;
}
B62:
F734::run(($l3 + 32) & 0xFFFFFFFF, ($l3 + 104) & 0xFFFFFFFF);
$l5 = (namespace\__loadI64($l3 + 48));
$l4 = (namespace\__loadI64($l3 + 40));
$l1 = (namespace\__loadI32($l3 + 36));
$l2 = (namespace\__loadI32($l3 + 32));
goto B7;
B20:
F1368::run(($l3 + 8) & 0xFFFFFFFF, $l1, $l2, 8.0);
$l5 = (namespace\__loadI64($l3 + 24));
$l4 = (namespace\__loadI64($l3 + 16));
$l1 = (namespace\__loadI32($l3 + 12));
$l2 = (namespace\__loadI32($l3 + 8));
B7:
namespace\__storeI32($l0, $l2);
namespace\__storeI32($l0 + 4, $l1);
namespace\__storeI64($l0 + 8, $l4);
namespace\__storeI64($l0 + 16, $l5);
$__bloodpdfEngineG0 = ($l3 + 128) & 0xFFFFFFFF;
}
}
