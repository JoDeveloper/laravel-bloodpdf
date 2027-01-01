<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F561 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l3 = ($__bloodpdfEngineG0 - 112) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$l4 = (namespace\__loadI328U($l1 + 824));
if (($l4)) { goto B9; }
if (((namespace\__loadI328U($l1 + 888)))) { goto B9; }
if (((namespace\__loadI328U($l1 + 952)))) { goto B9; }
$t6 = namespace\__loadI32($l1 + 1904);
$l5 = (namespace\__loadI64($l1 + 1912));
F1605::run($l0, (($l5 === 0)) ? 1299392 : $t6, $l5, $l2, ($l1 + 1184) & 0xFFFFFFFF);
goto B8;
B9:
$l6 = (namespace\__loadI64($l1 + 1912));
namespace\f78(($l3 + 8) & 0xFFFFFFFF, 0, 0, 0, 56, (\is_int($v64 = $l6 + 3) ? $v64 : namespace\__add64($l6, 3)), 0, 3864769737);
namespace\__storeI64($l3 + 96, 0);
namespace\__storeI32($l3 + 92, 0);
namespace\__storeI64($l3 + 104, (namespace\__loadI64($l3 + 24)));
namespace\__storeI6432($l3 + 88, (namespace\__loadI64($l3 + 8)));
if ((($l4 === 0))) { goto B35; }
$t12 = namespace\f74(($l3 + 88) & 0xFFFFFFFF, 56, 3864769737);
namespace\__copy($__bloodpdfEngineM, $t12, ($l1 + 832) & 0xFFFFFFFF, 56);
B35:
if ((((namespace\__loadI328U($l1 + 888)) === 0))) { goto B41; }
$t15 = namespace\f74(($l3 + 88) & 0xFFFFFFFF, 56, 3864769737);
namespace\__copy($__bloodpdfEngineM, $t15, ($l1 + 896) & 0xFFFFFFFF, 56);
B41:
if (((namespace\__loadI328U($l1 + 952)))) { goto B50; }
$l5 = 0;
goto B49;
B50:
$l7 = ($l1 + 960) & 0xFFFFFFFF;
$l5 = 0;
$l4 = 0;
goto B48;
B49:
$l4 = 1;
B48:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$t18 = $l4;
if ($t18 === 0) { goto B67; } elseif ($t18 === 1) { goto B66; } else { goto B66; }
B67:
$t19 = namespace\f74(($l3 + 88) & 0xFFFFFFFF, 56, 3864769737);
namespace\__copy($__bloodpdfEngineM, $t19, $l7, 56);
$l4 = 1;
continue 1;
B66:
if ((($l5 === $l6))) { goto B77; }
$t21 = namespace\__loadI32($l1 + 1904);
namespace\__copy($__bloodpdfEngineM, ($l3 + 32) & 0xFFFFFFFF, ($t21 + (namespace\__mul32((($l5 & 0xFFFFFFFF)), 56))) & 0xFFFFFFFF, 56);
$l5 = (\is_int($v64 = $l5 + 1) ? $v64 : namespace\__add64($l5, 1));
$l7 = ($l3 + 32) & 0xFFFFFFFF;
goto B76;
B77:
$l4 = (namespace\__loadI32($l3 + 88));
$l5 = (namespace\__loadI64($l3 + 96));
F1605::run($l0, (($l5 === 0)) ? 1299392 : $l4, $l5, $l2, ($l1 + 1184) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l3 + 104)) === 0))) { goto B8; }
namespace\f85($l4);
goto B8;
B76:
$l4 = 0;
continue 1;
}
B8:
$__bloodpdfEngineG0 = ($l3 + 112) & 0xFFFFFFFF;
}
}
