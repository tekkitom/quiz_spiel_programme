#include "View1.h"

#include <QApplication>

int main(int argc, char *argv[])
{
    QApplication a(argc, argv);
    View1 w;
    w.show();
    return QApplication::exec();
}
