<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1107 {
public static function run($l0, $l1) {
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l2 = ($__bloodpdfEngineG0 - 112) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
namespace\__zero24($l2 + 64);
namespace\__storeI64($l2 + 56, 0);
namespace\f65(($l2 + 32) & 0xFFFFFFFF, $l1);
$l3 = (namespace\__loadI64($l2 + 48));
namespace\__storeI64($l2 + 104, $l3);
$l4 = (namespace\__loadI64($l2 + 40));
namespace\__storeI64($l2 + 96, $l4);
namespace\__storeI32($l2 + 92, (namespace\__loadI32($l2 + 36)));
$l1 = (namespace\__loadI32($l2 + 32));
namespace\__storeI32($l2 + 88, $l1);
$l5 = (($l3 >> 56) & 255);
$l6 = (int)(($l3 < -6917529027641081856));
if ((namespace\__ltu64((($l6) ? ($l5 & 30) : $l4), 2))) { goto B30; }
$l6 = ($l6) ? (($l2 + 88) & 0xFFFFFFFF) : $l1;
$l1 = (namespace\__loadI328U($l6));
if ((($l1 === 34))) { goto B29; }
if ((($l1 === 39))) { goto B29; }
if ((($l3 < 1))) { goto B26; }
goto B28;
B30:
if ((($l3 >= 1))) { goto B28; }
goto B26;
B29:
if ((((namespace\__loadI328U((((($l6 + ((((($l3 < -6917529027641081856)) ? ($l5 & 31) : $l4) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4294967295) & 0xFFFFFFFF))) !== $l1))) { goto B50; }
F1108::run(($l2 + 56) & 0xFFFFFFFF, ($l2 + 88) & 0xFFFFFFFF);
$l1 = 1;
$l5 = (namespace\__loadI64($l2 + 72));
$l4 = (namespace\__loadI64($l2 + 64));
$l6 = (namespace\__loadI32($l2 + 56));
if ((((namespace\__loadI328U($l2 + 80)) !== 1))) { goto B27; }
if ((($l4 !== 1))) { goto B27; }
if (((namespace\__loadI328U($l6)))) { goto B27; }
$l7 = ($l0 + 8) & 0xFFFFFFFF;
if ((($l3 < 1))) { goto B71; }
namespace\f64(($l2 + 88) & 0xFFFFFFFF);
B71:
namespace\__storeI64($l7 + 16, (namespace\__loadI64($l6 + 24)));
namespace\__storeI64($l7 + 8, (namespace\__loadI64($l6 + 16)));
namespace\__storeI64($l7, (namespace\__loadI64($l6 + 8)));
$l3 = (namespace\__loadI64($l0 + 24));
if ((($l3 > 0))) { goto B83; }
if ((($l3 !== -5764607523034234880))) { goto B82; }
B83:
namespace\f115($l7);
B82:
F911::run($l6, 1, $l5);
goto B25;
B50:
if ((($l3 < 1))) { goto B26; }
B28:
namespace\f64(($l2 + 88) & 0xFFFFFFFF);
goto B26;
B27:
F911::run($l6, $l4, $l5);
$l3 = (namespace\__loadI64($l2 + 104));
$t29 = namespace\__loadI64($l2 + 96);
namespace\f67(($l2 + 8) & 0xFFFFFFFF, ($l2 + 88) & 0xFFFFFFFF, 1, namespace\__add64(((($l3 < -6917529027641081856)) ? (((($l3 >> 56) & 255)) & 31) : $t29), -1));
$l6 = (namespace\__loadI32($l2 + 8));
$l7 = (namespace\__loadI32($l2 + 12));
$l3 = (namespace\__loadI64($l2 + 16));
namespace\__storeI64($l0 + 24, (namespace\__loadI64($l2 + 24)));
namespace\__storeI64($l0 + 16, $l3);
namespace\__storeI32($l0 + 12, $l7);
namespace\__storeI32($l0 + 8, $l6);
if ((((namespace\__loadI64($l2 + 104)) < 1))) { goto B25; }
namespace\f64(($l2 + 88) & 0xFFFFFFFF);
goto B25;
B26:
$l1 = 0;
B25:
namespace\__storeI328($l0, $l1);
$__bloodpdfEngineG0 = ($l2 + 112) & 0xFFFFFFFF;
}
}
