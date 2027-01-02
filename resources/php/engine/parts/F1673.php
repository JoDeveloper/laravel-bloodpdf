<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1673 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l11 = 0.0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0.0;
$l5 = ($__bloodpdfEngineG0 - 192) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
$l6 = (namespace\__loadF64($l3 + 16));
$l7 = (namespace\f245($l4, $l6));
$l8 = (namespace\__loadF64($l3));
$l9 = (namespace\__loadF64($l3 + 24));
$l10 = (namespace\f245(($l4 + 24) & 0xFFFFFFFF, $l9));
namespace\__storeI64($l5 + 152, 0);
namespace\__storeI64($l5 + 144, 4607182418800017408);
namespace\__storeI64($l5 + 160, 0);
$l11 = $l7 + $l8;
namespace\__storeF64($l5 + 176, $l11);
namespace\__storeI64($l5 + 168, 4607182418800017408);
$t5 = namespace\__loadF64($l3 + 8);
$l12 = $l10 + $t5;
namespace\__storeF64($l5 + 184, $l12);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l2 === 0))) { goto B34; }
$l13 = 1.0;
$l14 = 0.0;
$l8 = 0.0;
$l10 = 0.0;
$l7 = 1.0;
$l15 = 0.0;
$t8 = (namespace\__loadI328U($l1));
if ($t8 === 0) { goto B53; } elseif ($t8 === 1) { goto B52; } elseif ($t8 === 2) { goto B51; } elseif ($t8 === 3) { goto B50; } elseif ($t8 === 4) { goto B49; } elseif ($t8 === 5) { goto B48; } elseif ($t8 === 6) { goto B47; } elseif ($t8 === 7) { goto B31; } elseif ($t8 === 8) { goto B46; } elseif ($t8 === 9) { goto B45; } else { goto B53; }
B53:
$t9 = namespace\__loadF64((($l1 + 16) & 0xFFFFFFFF));
$t10 = namespace\__loadF64((($l1 + 32) & 0xFFFFFFFF));
$l15 = $t9 + ($l9 * (namespace\__fdiv($t10, (100.0))));
$t11 = namespace\__loadF64((($l1 + 8) & 0xFFFFFFFF));
$t12 = namespace\__loadF64((($l1 + 24) & 0xFFFFFFFF));
$l14 = $t11 + ($l6 * (namespace\__fdiv($t12, (100.0))));
$l8 = 0.0;
$l10 = 0.0;
$l7 = 1.0;
goto B31;
B52:
$l7 = (namespace\__loadF64((($l1 + 16) & 0xFFFFFFFF)));
$l13 = (namespace\__loadF64((($l1 + 8) & 0xFFFFFFFF)));
goto B33;
B51:
$l8 = (namespace\__loadF64((($l1 + 8) & 0xFFFFFFFF))) * (0.017453292519943295);
$l7 = (F1484::run($l8));
$l8 = (F1483::run($l8));
$l10 = -$l8;
$l15 = 0.0;
$l13 = $l7;
goto B31;
B50:
$l10 = (F1674::run((namespace\__loadF64((($l1 + 8) & 0xFFFFFFFF))) * (0.017453292519943295)));
$l8 = (F1674::run((namespace\__loadF64((($l1 + 16) & 0xFFFFFFFF))) * (0.017453292519943295)));
goto B43;
B49:
$l10 = (F1674::run((namespace\__loadF64((($l1 + 8) & 0xFFFFFFFF))) * (0.017453292519943295)));
$l8 = 0.0;
goto B43;
B48:
$l8 = (F1674::run((namespace\__loadF64((($l1 + 8) & 0xFFFFFFFF))) * (0.017453292519943295)));
goto B44;
B47:
$l15 = (namespace\__loadF64((($l1 + 48) & 0xFFFFFFFF)));
$l14 = (namespace\__loadF64((($l1 + 40) & 0xFFFFFFFF)));
$l7 = (namespace\__loadF64((($l1 + 32) & 0xFFFFFFFF)));
$l10 = (namespace\__loadF64((($l1 + 24) & 0xFFFFFFFF)));
$l8 = (namespace\__loadF64((($l1 + 16) & 0xFFFFFFFF)));
$l13 = (namespace\__loadF64((($l1 + 8) & 0xFFFFFFFF)));
goto B31;
B46:
$l7 = (F1484::run((namespace\__loadF64((($l1 + 8) & 0xFFFFFFFF))) * (0.017453292519943295)));
goto B33;
B45:
$l13 = (F1484::run((namespace\__loadF64((($l1 + 8) & 0xFFFFFFFF))) * (0.017453292519943295)));
$l8 = 0.0;
B44:
$l10 = 0.0;
B43:
$l7 = 1.0;
goto B32;
B34:
namespace\__storeI64($l5 + 56, 0);
namespace\__storeI64($l5 + 48, 4607182418800017408);
namespace\__storeI64($l5 + 64, 0);
namespace\__storeI64($l5 + 72, 4607182418800017408);
namespace\__storeF64($l5 + 88, -$l12);
namespace\__storeF64($l5 + 80, -$l11);
F1504::run($l0, ($l5 + 144) & 0xFFFFFFFF, ($l5 + 48) & 0xFFFFFFFF);
$__bloodpdfEngineG0 = ($l5 + 192) & 0xFFFFFFFF;
return;
B33:
$l8 = 0.0;
$l10 = 0.0;
B32:
$l15 = 0.0;
B31:
namespace\__storeF64($l5 + 136, $l15);
namespace\__storeF64($l5 + 128, $l14);
namespace\__storeF64($l5 + 120, $l7);
namespace\__storeF64($l5 + 112, $l10);
namespace\__storeF64($l5 + 104, $l8);
namespace\__storeF64($l5 + 96, $l13);
F1504::run($l5, ($l5 + 144) & 0xFFFFFFFF, ($l5 + 96) & 0xFFFFFFFF);
namespace\__copy($__bloodpdfEngineM, ($l5 + 144) & 0xFFFFFFFF, $l5, 48);
$l2 = (\is_int($v64 = $l2 + -1) ? $v64 : namespace\__add64($l2, -1));
$l1 = ($l1 + 56) & 0xFFFFFFFF;
continue 1;
}
}
}
