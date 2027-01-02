<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1768 {
public static function run($l0, $l1) {
$l2 = 0.0;
$l3 = 0.0;
$l4 = 0.0;
$l5 = 0;
$l6 = 0.0;
if ((((namespace\__loadI328U($l1 + 41)) !== 1))) { goto B8; }
$l2 = (namespace\__loadF64($l0));
$l3 = (namespace\__loadF64($l1));
if ((($l2 > $l3))) { goto B7; }
if ((($l3 != $l3))) { goto B7; }
$l4 = $l3;
if ((($l2 != $l3))) { goto B6; }
$l4 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l3))[1]) & (\unpack('q', \pack('e', $l2))[1]))))[1];
goto B6;
B8:
$l2 = (namespace\__loadF64($l1 + 16));
if ((((namespace\__loadI328U($l0 + 40)) !== 1))) { goto B28; }
$l2 = (namespace\__loadF64($l0 + 16)) + $l2;
namespace\__storeF64($l0 + 16, $l2);
$l3 = (namespace\__loadF64($l0 + 32));
$l4 = (namespace\__loadF64($l1 + 32));
if ((($l3 > $l4))) { goto B35; }
if ((($l4 != $l4))) { goto B35; }
if ((($l3 == $l4))) { goto B44; }
$l3 = $l4;
goto B35;
B44:
$l3 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l4))[1]) & (\unpack('q', \pack('e', $l3))[1]))))[1];
B35:
namespace\__storeF64($l0 + 32, $l3);
$l5 = (namespace\__loadI328U($l1 + 40));
namespace\__storeI328($l0 + 40, $l5);
$t17 = namespace\__loadF64($l0 + 24);
$l4 = (namespace\__loadF64($l1 + 24));
namespace\__storeF64($l0 + 24, ($l5) ? ($t17 + $l4) : $l4);
if ((($l2 > $l3))) { goto B60; }
if ((($l3 != $l3))) { goto B60; }
if ((($l2 == $l3))) { goto B65; }
$l2 = $l3;
goto B60;
B65:
$l2 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l3))[1]) & (\unpack('q', \pack('e', $l2))[1]))))[1];
B60:
namespace\__storeF64($l0, $l2);
return;
B28:
$l3 = (namespace\__loadF64($l1));
$l6 = (namespace\__loadF64($l0 + 24));
$l2 = $l6 + $l2;
if ((($l3 > $l2))) { goto B76; }
if ((($l2 != $l2))) { goto B76; }
if ((($l3 == $l2))) { goto B86; }
$l3 = $l2;
goto B76;
B86:
$l3 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l2))[1]) & (\unpack('q', \pack('e', $l3))[1]))))[1];
B76:
$l2 = (namespace\__loadF64($l0));
if ((($l2 > $l3))) { goto B95; }
if ((($l3 != $l3))) { goto B95; }
$l4 = $l3;
if ((($l2 != $l3))) { goto B94; }
$l4 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l3))[1]) & (\unpack('q', \pack('e', $l2))[1]))))[1];
goto B94;
B95:
$l4 = $l2;
B94:
namespace\__storeF64($l0, $l4);
$l2 = (namespace\__loadF64($l0 + 32));
if ((($l2 > $l3))) { goto B111; }
if ((($l3 != $l3))) { goto B111; }
if ((($l2 == $l3))) { goto B118; }
$l2 = $l3;
goto B111;
B118:
$l2 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l3))[1]) & (\unpack('q', \pack('e', $l2))[1]))))[1];
B111:
namespace\__storeF64($l0 + 32, $l2);
namespace\__storeI328($l0 + 40, 0);
$l3 = (namespace\__loadF64($l1 + 24));
namespace\__storeF64($l0 + 24, ((namespace\__loadI328U($l1 + 40))) ? ($l6 + $l3) : $l3);
return;
B7:
$l4 = $l2;
B6:
namespace\__storeF64($l0, $l4);
$l2 = (namespace\__loadF64($l0 + 32));
if ((($l2 > $l3))) { goto B137; }
if ((($l3 != $l3))) { goto B137; }
if ((($l2 == $l3))) { goto B144; }
$l2 = $l3;
goto B137;
B144:
$l2 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l3))[1]) & (\unpack('q', \pack('e', $l2))[1]))))[1];
B137:
namespace\__storeF64($l0 + 32, $l2);
namespace\__storeI328($l0 + 40, 0);
namespace\__storeF64($l0 + 24, (namespace\__loadF64($l1 + 24)));
}
}
