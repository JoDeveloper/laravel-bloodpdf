<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1005 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0.0;
$l5 = 0.0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0.0;
$l2 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
F1748::run(($l2 + 16) & 0xFFFFFFFF, $l1);
if ((((namespace\__loadI328U($l2 + 16)) !== 1))) { goto B16; }
namespace\__storeI32($l2 + 8, (namespace\__loadI32($l2 + 41)));
namespace\__storeI32($l2 + 11, (namespace\__loadI32($l2 + 44)));
$l3 = ($l1 + 112) & 0xFFFFFFFF;
$l4 = (namespace\__loadF64($l2 + 24));
$l5 = (namespace\__loadF64($l2 + 32));
$l6 = (namespace\__loadI328U($l2 + 40));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
F1743::run($l1);
$l7 = (namespace\__loadI64($l1 + 168));
$l8 = (namespace\__loadI64($l1 + 128));
$t9 = namespace\__loadI64($l1 + 120);
$l9 = (int)(($l8 < -6917529027641081856));
if ((!namespace\__ltu64($l7, (($l9) ? (((($l8 >> 56) & 255)) & 31) : $t9)))) { goto B35; }
$t11 = namespace\__loadI32($l3);
$l9 = (namespace\__loadI328U((((($l9) ? $l3 : $t11) + (($l7 & 0xFFFFFFFF))) & 0xFFFFFFFF)));
$t13 = ($l9 + 4294967253) & 0xFFFFFFFF;
if ($t13 === 0) { goto B44; } elseif ($t13 === 1) { goto B35; } elseif ($t13 === 2) { goto B44; } else { goto B35; }
B44:
namespace\__storeI64($l1 + 168, (\is_int($v64 = $l7 + 1) ? $v64 : namespace\__add64($l7, 1)));
F1748::run(($l2 + 16) & 0xFFFFFFFF, $l1);
if ((((namespace\__loadI328U($l2 + 16)) === 1))) { goto B34; }
namespace\__storeI328($l0, 0);
goto B15;
B35:
namespace\__storeI328($l0 + 24, $l6);
namespace\__storeF64($l0 + 16, $l5);
namespace\__storeF64($l0 + 8, $l4);
namespace\__storeI328($l0, 1);
namespace\__storeI32($l0 + 25, (namespace\__loadI32($l2 + 8)));
namespace\__storeI32($l0 + 28, (namespace\__loadI32($l2 + 11)));
goto B15;
B34:
$l10 = (namespace\__loadI328U($l2 + 40));
if ((($l10 ^ $l6) & 1)) { goto B69; }
$l6 = ($l6 & $l10) & 1;
$l11 = (namespace\__loadF64($l2 + 32));
$l9 = (int)(($l9 === 43));
$l5 = $l5 + (($l9) ? $l11 : (-$l11));
$l11 = (namespace\__loadF64($l2 + 24));
$l4 = $l4 + (($l9) ? $l11 : (-$l11));
continue 1;
B69:
break;
}
namespace\__storeI328($l0, 0);
goto B15;
B16:
namespace\__storeI328($l0, 0);
B15:
$__bloodpdfEngineG0 = ($l2 + 48) & 0xFFFFFFFF;
}
}
