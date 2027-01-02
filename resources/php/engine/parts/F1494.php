<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1494 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineG0;
$l5 = 0.0;
$l6 = 0.0;
$l4 = ($__bloodpdfEngineG0 - 160) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
if (((namespace\__loadI328U($l3)))) { goto B7; }
namespace\__storeI64($l4 + 80, 0);
namespace\__storeI64($l4 + 72, 0);
namespace\__storeI64($l4 + 56, 0);
namespace\__storeI64($l4 + 64, 0);
$l5 = 1.0;
$l6 = 1.0;
goto B6;
B7:
namespace\__storeI64($l4 + 72, (namespace\__loadI64($l3 + 16)));
namespace\__storeI64($l4 + 80, (namespace\__loadI64($l3 + 24)));
namespace\__storeI64($l4 + 56, (namespace\__loadI64($l3 + 40)));
namespace\__storeI64($l4 + 64, (namespace\__loadI64($l3 + 48)));
$l5 = (namespace\__loadF64($l3 + 32));
$l6 = (namespace\__loadF64($l3 + 8));
B6:
namespace\__storeF64($l4 + 8, $l6);
namespace\__storeI64($l4 + 16, (namespace\__loadI64($l4 + 72)));
namespace\__storeI64($l4 + 24, (namespace\__loadI64($l4 + 80)));
namespace\__storeF64($l4 + 32, $l5);
namespace\__storeI64($l4 + 40, (namespace\__loadI64($l4 + 56)));
namespace\__storeI64($l4 + 48, (namespace\__loadI64($l4 + 64)));
F1504::run(($l4 + 112) & 0xFFFFFFFF, $l1, ($l4 + 8) & 0xFFFFFFFF);
namespace\__zero24($l4 + 88);
F410::run(($l4 + 88) & 0xFFFFFFFF, 1221496, $l2);
namespace\f94(($l4 + 88) & 0xFFFFFFFF, 1061351, 10);
F1542::run(($l4 + 88) & 0xFFFFFFFF, ($l4 + 112) & 0xFFFFFFFF);
namespace\f94(($l4 + 88) & 0xFFFFFFFF, 1068768, 4);
$l3 = (F938::run($l0, ($l4 + 88) & 0xFFFFFFFF));
$l2 = (namespace\__loadI32($l1 + 152));
namespace\__storeI32((namespace\f69(($l1 + 144) & 0xFFFFFFFF, 4, 77876215)), $l3);
$__bloodpdfEngineG0 = ($l4 + 160) & 0xFFFFFFFF;
return $l2;
}
}
