#ifndef VIEW1_H
#define VIEW1_H

#include <QWidget>
#include <memory>
#include "modeldata.h"
#include "controller.h"

using namespace std;

QT_BEGIN_NAMESPACE
namespace Ui {
class View1;
}
QT_END_NAMESPACE

class View1 : public QWidget
{
    Q_OBJECT

public:
    explicit View1(QWidget *parent = nullptr);
    ~View1() override;

private slots:
    void startStopNetServer();
    void clearLog();
    void editNetClient();
    void disconnectNetClient();

private:
    Ui::View1 *ui;
    unique_ptr<Controller> myController;
    unique_ptr<ModelData> myModelData;
};
#endif // VIEW1_H
