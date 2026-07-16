#ifndef CONTROLLER_H
#define CONTROLLER_H

#include <QObject>
#include <QTcpServer>
#include <vector>
#include "gamemaster.h"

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

    QTcpServer* tcpServer;
    bool tcpServerListening;

    vector<unique_ptr<GameMaster>> gameMasterVector;

private slots:
    void newConnection();


};

#endif // CONTROLLER_H
