#ifndef CONTROLLER_H
#define CONTROLLER_H

#include <QObject>
#include <QTcpServer>
#include <memory>

using namespace std;

class Controller : public QObject
{
    Q_OBJECT
public:
    Controller(QObject *parent = nullptr);
    bool tcpServerIsListening();

public slots:
    void startTcpServer(ushort portNr);
    void closeTcpServer();
private:

    unique_ptr<QTcpServer> tcpServer;
    bool tcpServerListening;
};

#endif // CONTROLLER_H
